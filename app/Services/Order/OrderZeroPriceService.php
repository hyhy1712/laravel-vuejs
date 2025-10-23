<?php

namespace App\Services\Order;

use App\Events\Order\OrderZeroPriceCreated;
use App\Models\Order\Order;
use App\Repositories\System\UserRepository;
use App\Services\Redis\Crm1RedisService;
use Carbon\Carbon;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use \Illuminate\Redis\Connections\Connection as RedisConnection;
use Log;


class OrderZeroPriceService
{
    private RedisConnection $redis;
    protected array $productKeyMap = [
        1 => 'edupia',
        2 => 'kid',
        3 => 'second',
    ];

    protected $userIdDefault = 1;
    protected $userCareIdDefault = 1015;
    protected $dayNumber = 0;
    protected $numberOfOrder = 1;
    protected $priceDefault = 0;
    protected $packageIdDefault = 163;
    protected $packageType = 1;

    protected int $price = 0;

    protected int $defaultType = 1; // fallback nếu không khớp

    public function __construct(private UserRepository $userRepository)
    {
        $this->redis = Redis::connection('crm1');
    }

    public function create($orderData): void
    {
        $dataOrder = $this->formatDataOrder($orderData);

        $order = Order::create($dataOrder);

        if (!empty($order)) {
            event(new OrderZeroPriceCreated($order));
        }
    }

    private function formatDataOrder($order): array
    {
        $data = [
            'number_of_order' => $this->numberOfOrder,
            'user_id' => $this->userIdDefault,
            'user_care_id' => $this->userCareIdDefault,
            'ship_code' => $this->getShipCode($this->userIdDefault),
            'group_id' => $order->group_id ?? $this->getAdminGroupIdByUserId($this->userIdDefault),
            'number_day' => $this->dayNumber,
            'package_id' => $this->packageIdDefault,
            'price' => $this->priceDefault,
            'fot_id' => Order::FOT_SHIP_NOW,
            'status' => Order::STATUS_UNPAID,
            'order_no' => $this->incrementDailyOrderCounter(),
            'json_items' => json_encode(['main_order_name' => $order->package->name]),
            'order_date' => now(),
        ];

        $order = array_merge($order->toArray(), $data);

        unset($order['id'], $order['created_at'], $order['updated_at']);

        return $order;
    }

    private function getShipCode(int $userID): ?string
    {
        $user = $this->userRepository->select('code_ship')->find($userID);
        if (!$user) {
            return null;
        }

        // Tạo chuỗi base: yyMMddHis + CODESHIP + rand(0-9)
        $baseCode = date('ymdhis') . strtoupper($user->code_ship) . rand(0, 9);
        $baseCode = str_replace('.', '', $baseCode);

        return $this->getUniqueShipCode($baseCode, 'order');
    }

    private function getUniqueShipCode(string $baseCode, string $table = 'order'): string
    {
        $query = DB::table($table)->where('ship_code', 'like', "%{$baseCode}%");

        if ($query->count() === 0) {
            return "684{$baseCode}01"; // nếu chưa có thì mặc định là 01
        }

        // Lấy tất cả ship_code đã tồn tại
        $codes = $query->pluck('ship_code')->toArray();

        // Tìm số lớn nhất hiện tại
        $max = 0;
        foreach ($codes as $code) {
            $num = (int)str_replace(['684', $baseCode], '', $code);
            $max = max($max, $num);
        }

        // +1 để tạo code mới
        $next = str_pad($max + 1, 2, '0', STR_PAD_LEFT);

        return "684{$baseCode}{$next}";
    }

    private function getAdminGroupIdByUserId($userID)
    {
        $user = $this->userRepository->find($userID);
        $groupId = $user->groups()->first()->id ?? null;

        return $groupId;
    }

    private function incrementDailyOrderCounter(): int
    {
        $date = now()->format('Ymd');
        $key = sprintf('redis.key.order.no.per.day.%s', $date);

        $orderCounter = $this->redis->incr($key);
        $ttl = $this->redis->ttl($key);

        if ($ttl === -1) {
            $seconds = now()->diffInSeconds(Carbon::tomorrow());
            $this->redis->expire($key, $seconds);
        }

        return $orderCounter;
    }

    public function generateCode(string $phone): array
    {
        $url = rtrim(config('license.babilala.url'), '/') . '/api/genCodeAllProduct';
        $product = $this->productKeyMap[(int)$this->packageType]
            ?? $this->productKeyMap[$this->defaultType];

        $body = [
            'phone' => $phone,
            'json_data' => json_encode([
                $product => [
                    'days' => (int)$this->dayNumber,
                    'type' => 1,
                    'packageid' => $this->packageIdDefault,
                ],
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'number' => (int)$this->numberOfOrder,
            'is_paid' => (int)($this->price > 0),
        ];

        $response = http_request('POST', $url, $body);

        $status = $response->getStatusCode();
        $resBody = json_decode((string)$response->getBody(), true);

        Log::info('Gen code request/response', compact('url', 'body', 'status', 'resBody'));

        return in_array($status, [Response::HTTP_OK, Response::HTTP_CREATED], true)
            ? $resBody
            : [];
    }
}

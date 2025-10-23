<?php

namespace App\Services\Order;

use App\Exports\OrdersExport;
use App\Helpers\ExcelHelper;
use App\Models\Order\Order;
use App\Repositories\Campaign\CampaignRepository;
use App\Repositories\Order\OrderRepository;
use App\Repositories\System\UserRepository;
use App\Services\Campaign\CampaignService;
use App\Services\Group\GroupService;
use App\Services\Group\GroupSaleService;
use App\Services\Product\PackageService;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Redis;
use Log;

class OrderService
{
    const SERVICE_NAME = 'orders';
    protected $paymentMethods = [
        'cod' => 1,
        'chuyen khoan' => 2,
        'thanh toan tra gop' => 3
    ];

    protected $fotIds = [
        'don vi chuyen phat' => 1,
        'ship luon' => 2,
        'tinh chuyen' => 3,
        'chuyen ma mem' => 4,
        'nha truong' => 5
    ];

    public function __construct(
        private OrderRepository    $orderRepository,
        private UserRepository     $userRepository,
        private CampaignRepository $campaignRepository,
        private GroupService       $groupService,
        private GroupSaleService       $groupSaleService,
        private PackageService     $packageService,
        private OrderZeroPriceService $orderZeroPriceService,
        private CampaignService     $campaignService,
    )
    {
        $this->redis = Redis::connection('crm1');
    }

    public function list(array $params = [], $columns = ['*'], $relationShip = [], $orderBy = ['id' => 'desc'], $paginate = true)
    {
        $params = $this->prepareFilterParams($params);
        $orders = $this->orderRepository->list($params, $columns, $relationShip, $orderBy, $paginate);
        $statusCountResults = $this->orderRepository->getOrderStatusTotals($params)->toArray();
        $orderStatusTotals = $this->formatOrderStatusTotals($statusCountResults);
        return ['orders' => $orders, 'orderStatusTotals' => $orderStatusTotals];
    }

    private function formatOrderStatusTotals(array $rawTotals): array
    {
        $orderStatusTotals= [];

        foreach ($rawTotals as $key => $value) {
            if(is_null($value['status'])) {
                continue;
            }
            $orderStatusTotals[$value['status']] = $value['total'];
        }

        return $orderStatusTotals;
    }

    private function prepareFilterParams(array $params): array
    {
        // Map các tham số dạng "range" (khoảng thời gian)
        $map = [
            'created_at_range' => 'created_at',
            'order_date_range' => 'order_date',
        ];

        foreach ($map as $paramKey => $targetKey) {
            if (!empty($params[$paramKey])) {
                $params[$targetKey] = $this->splitDateRange($params[$paramKey]);
            }
        }

        // Xử lý group_id:
        $params['group_id'] = $this->getGroupIdByBusinessUnit(
            $params['business_unit_type'] ?? [],
            $params['group_id'] ?? []
        );

        // Xử lý category_id -> package
        if(!empty($params['category_id'])) {
         $packageIds = $this->packageService->list(params: ['type' => $params['category_id']],columns: ['id'], paginate: false)->pluck('id')->toArray();
            $params['package_id'] = $packageIds ?? [];
        }

        if(!empty($params['source_type'])) {
            $campaignCodes = $this->campaignService->list(params: ['source_type' => $params['source_type']],columns: ['code'], paginate: false)->pluck('code')->toArray();
            $params['campaign_code'] = $campaignCodes ?? [];
        }
        return $params;
    }

    private function splitDateRange($dateRange) {
        $parts = preg_split('/\s+/', trim($dateRange));
        if (count($parts) === 2) {
            try {
                $start = Carbon::createFromFormat('d/m/Y', trim($parts[0]))->startOfDay();
                $end   = Carbon::createFromFormat('d/m/Y', trim($parts[1]))->endOfDay();

                return [
                    'start' => $start->format('Y-m-d H:i:s'),
                    'end'   => $end->format('Y-m-d H:i:s'),
                ];
            } catch (\Exception $e) {

            }
        }

        return [];
    }

    public function getOrderById($id)
    {
        return $this->orderRepository->find($id);
    }

    public function create($data): array|Order
    {
        try {
            $orderData = $this->orderRepository->create($this->prepareCreateData($data));

            return $orderData;
        } catch (Exception $e) {
            Log::error('[' . __METHOD__ . '] :' . $e->getMessage());

            return [];
        }
    }

    public function update($id, $data): array
    {
        try {
            $order = $this->orderRepository->find($id);

            if ($data['status'] == Order::STATUS_PAID && $order->success_at == null) {
                if ($order->fot_id == Order::FOT_MEMBER_TRANSFER && $data['status'] != $order->status) {
                    if (!empty($order->item_id) || !empty($order->item_id_2) || !empty($order->item_id_3)) {
                        $this->orderZeroPriceService->create($order);
                    }
                }
                $data['success_at'] = Carbon::now();
            }

            $order->update($data);

            $this->logAction('updated', 'Order', $id, $data);

            return [
                'status' => true,
                'message' => __('messages.order.update.update_success'),
            ];
        } catch (Exception $e) {
            Log::error(sprintf('[%s] : %s', __METHOD__, $e->getMessage()));

            return [
                'status' => false,
                'message' => __('messages.order.update.update_error'),
            ];
        }
    }

    public function updates($data): array
    {
        try {
            $this->orderRepository
                ->whereIn('id', $data['ids'] ?? [])
                ->update(Arr::except($data, ['ids']));
            return [
                'status' => true,
            ];
        } catch (Exception $e) {
            Log::error(sprintf('[%s] : %s', __METHOD__, $e->getMessage()));

            return [
                'status' => false,
            ];
        }
    }

    private function prepareCreateData(array $data): array
    {
        // todo bổ sung luồng generate code sau khi tạo đơn hàng lần sau
        $package = $this->packageService->detail($data['package_id'] ?? 0);
        $campaign = $this->campaignService->detail($data['campaign_id'] ?? 0);
        $groupSale = $this->groupSaleService->getGroupSaleByUserId($data['user_id'] ?? 0);

        $orderData = [
            // Thông tin từ gói học đã chọn
            'package_sku'       => $package->sku ?? '',
            'bitrix_package_id' => $package->bitrix_package_id,
            'number_day'        => $package->day,
            'price'             => $package->price,
            'total_payment'     => $package->total_payment, // cần làm rõ

            // Giá trị mặc định
            'package_item'      => Order::PACKAGE_ITEM_DEFAULT,
            'number_of_order'   => Order::NUMBER_OF_ORDER_DEFAULT,
            'money_received'    => Order::MONEY_RECEIVED_DEFAULT,
            'status'            => Order::STATUS_DEFAULT,
            'shipping_fee'      => Order::SHIPPING_FEE_DEFAULT,
            'user_care_id'      => Order::USER_CARE_ID_DEFAULT,
            'type'              => Order::TYPE_DEFAULT,
            'sms_status'        => Order::SMS_STATUS_DEFAULT,
            'deactived'         => Order::DEACTIVED_DEFAULT,
            'price_discount'    => Order::PRICE_DISCOUNT_DEFAULT,
            'order_type'        => Order::ORDER_TYPE_DEFAULT,
            'payment_status'    => Order::PAYMENT_STATUS_DEFAULT,

            // Thông tin hệ thống
            'created_by'        => auth()->id(),
            'campaign_code'     => $campaign->code,
            'campaign_name'     => $campaign->name,
            'order_no'          => $this->incrementDailyOrderCounter(),
            'group_id'          => $groupSale->id,

            // Code/Serial (sẽ generate sau khi tạo đơn)
            'code'              => '',
            'serial_number'     => '',
        ];

        $orderData =  array_merge($orderData, $data);
        $orderData['order_date'] = \Carbon\Carbon::parse($orderData['order_date'])->format('Y-m-d H:i:s');

        return $orderData;
    }

    private function getGroupIdByBusinessUnit(array $businessUnit, array $groupId): array
    {
        $groupId = array_map('intval', $groupId);

        if (!empty($businessUnit)) {
            $group = $this->groupService
                ->getGroupByBusinessUnitType($businessUnit)
                ->pluck('id')
                ->toArray();

            $groupId = array_merge($groupId, $group);
            $groupId = array_unique($groupId);
        }

        return $groupId;
    }

    public function export($params)
    {
        $paramFilter = $this->prepareFilterParams($params['filter']);
        return ExcelHelper::exportQueue(OrdersExport::class, $paramFilter, self::SERVICE_NAME, $params['file_extension']);
    }

    public function detail($id, $relationShip = [])
    {
        return $this->orderRepository->with($relationShip)->findWhereFirst(['id' => $id]);
    }

    protected function logAction(string $action, string $model, int|string $id, array $data = []): void
    {
        $user = auth()->user();

        Log::info(sprintf(
            '[%s] : %s #%s %s by User #%s (%s). Data: %s',
            __METHOD__,
            $model,
            $id,
            $action, // create | update | delete
            $user->id ?? 0,
            $user->name ?? 'system',
            json_encode($data, JSON_UNESCAPED_UNICODE)
        ));
    }

    public function closeMultipleOrders($ids)
    {
        $this->orderRepository->whereIn('id', $ids)
            ->where('status', Order::NOT_YET_SHIPPED)
            ->update([
                'status' => Order::ORDER_CLOSED
            ]);
    }

    public function showPdf($id, $relationShip = [])
    {
        try {
            $order = $this->detail($id, $relationShip);
            if(!$order) {
                return [];
            }

            $items = json_decode($order->json_items, true);
            $productNames = $this->getProductName([$order]);

            return $this->buildPdfData($items, $productNames, $order);
        }
        catch (\Throwable $e) {
            Log::error(sprintf('[%s] %s in %s:%d', __METHOD__, $e->getMessage(), $e->getFile(), $e->getLine()));
            return [];
        }
    }

    public function showMultiplePdf(array $ids, $relationShip = [])
    {
        $dataPdf = [];

        try {
            $orders = $this->orderRepository
                ->with($relationShip)
                ->findWhereIn('id', $ids);

            if ($orders->isEmpty()) {
                return [];
            }

            $productNames = $this->getProductName($orders);

            foreach ($orders as $order) {
                $items = json_decode($order->json_items, true);
                $dataPdf = array_merge($dataPdf, $this->buildPdfData($items, $productNames, $order));
            }

            return $dataPdf;
        }
        catch (\Throwable $e) {
            Log::error(sprintf('[%s] %s in %s:%d', __METHOD__, $e->getMessage(), $e->getFile(), $e->getLine()));
            return [];
        }
    }

    private function buildPdfData(array $jsonItems, $productNames, $order): array
    {
        $dataPdf = [];
        $common = [
            'customer_name' => $order->customer_name ?? '',
            'phone' => $order->phone ?? '',
            'address' => $order->address ?? '',
            'district_name' => $order->districtInfo->name ?? '',
            'province_name' => $order->provinceInfo->name ?? '',
            'package_name' => $order->package->name ?? '',
            'posms' => $this->formatPosms($order),
            'ship_code' => $order->ship_code ?? '',
            'no' => $order->order_no ?? '',
            'total_payment' => (float)$order->price - (float)($order->percent ?? 0),
        ];

        foreach ($jsonItems as $item) {
            if (!empty($item['code'])) {
                $dataPdf[] = array_merge([
                    'code' => strtoupper($item['code']),
                    'serial' => $item['serial'] ?? '',
                    'product' => $productNames[$item['product_id']] ?? $item['product_id']
                ], $common);
            }
        }

        return $dataPdf;
    }

    private function formatPosms($order): string
    {
        return implode("<br>", array_filter([
            $order->gift?->name ?? '',
            $order->gift_2?->name ?? '',
            $order->gift_3?->name ?? '',
        ]));
    }

    private function getProductName($orders): array
    {
        $defaultProduct = "EDUPIA";
        $products = [];
        $productIds = [];
        $orderItemsMap = [];

        // Lấy toàn bộ product_id và lưu json_items đã decode
        foreach ($orders as $order) {
            $items = json_decode($order->json_items, true) ?? [];
            $orderItemsMap[$order->id] = $items;

            foreach ($items as $item) {
                if (!empty($item['code']) && !empty($item['product_id'])) {
                    $productIds[$item['product_id']] = true; // dùng array key để unique
                }
            }
        }

        // Lấy category product map chỉ 1 lần
        $packages = $this->packageService->getCategoryProductsMapByPackageIds(array_keys($productIds));

        // Build products map
        foreach ($orders as $order) {
            $productNameForOrder = $defaultProduct;

            if (!str_contains($order->code, ",")) {
                $packageType = $order->package->type ?? 0;
                if ($packageType == 3) {
                    $productNameForOrder = "EDUPIA-KID";
                } elseif ($packageType == 4) {
                    $productNameForOrder = "EDUPIA-SECOND";
                } elseif ($packageType == 5) {
                    $productNameForOrder = "BABILALA";
                }
            }

            foreach ($orderItemsMap[$order->id] as $item) {
                if (!empty($item['code']) && !empty($item['product_id'])) {
                    $products[$item['product_id']] = $packages[$item['product_id']] ?? $productNameForOrder;
                }
            }
        }

        return $products;
    }

    public function incrementDailyOrderCounter(): int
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

    public function generateShipCodeByUserId($userId)
    {
        $user = $this->userRepository->find($userId);
        $time = Carbon::now()->format('ymdhms');
        $codeShipUser = strtoupper($user->code_ship);
        $number = random_int(0,9);
        $shipCode = $time.$codeShipUser.$number;
        return strtoupper($this->getUniqueShipCode($shipCode)) ?? '';
    }

    public function getUniqueShipCode(string $baseCode): string
    {
        $prefix = '684';
        $existing = $this->orderRepository
            ->where('ship_code', 'like', "%{$baseCode}%")
            ->pluck('ship_code')
            ->toArray();

        // chưa có ship code nào thì trả luôn mặc định 01
        if (empty($existing)) {
            return $prefix . $baseCode . '01';
        }

        // tìm số lớn nhất ở cuối
        $max = 0;
        foreach ($existing as $code) {
            $suffix = str_replace([$prefix, $baseCode], '', $code);
            if (ctype_digit($suffix)) {
                $max = max($max, (int)$suffix);
            }
        }

        // tăng lên 1, rồi padding 2 chữ số
        $next = str_pad($max + 1, 2, '0', STR_PAD_LEFT);

        return $prefix . $baseCode . $next;
    }


}

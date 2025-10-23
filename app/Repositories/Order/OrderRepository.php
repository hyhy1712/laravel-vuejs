<?php

namespace App\Repositories\Order;

use App\Models\Order\Order;
use App\Repositories\BaseRepository;
use App\Repositories\Traits\Filterable;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class OrderRepository extends BaseRepository
{
    use Filterable;

    protected $filterFields = [
        // 1. Lọc theo giá trị cụ thể, có index → giúp giảm sớm kết quả
        'phone' => 'phone',
        'ids' => [self::CONDITION_FILTER_FIELD_NOT_EMPTY, 'IN', 'id'],

        // 2. Lọc theo ngày, thường có index (và quan trọng)
        'created_at' => [self::CONDITION_FILTER_FIELD_ISSET, 'BETWEEN', 'created_at'],
        'order_date' => [self::CONDITION_FILTER_FIELD_ISSET, 'BETWEEN', 'order_date'],

        // 3. Các điều kiện định danh có cardinality cao
        'user_id' => [self::CONDITION_FILTER_FIELD_NOT_EMPTY, 'IN', 'user_id'],
        'user_care_id' => [self::CONDITION_FILTER_FIELD_NOT_EMPTY, 'IN', 'user_care_id'],

        // 4. Các nhóm, trạng thái, đơn vị giao
        'status' => [self::CONDITION_FILTER_FIELD_NOT_EMPTY, 'IN', 'status'],
        'group_id' => [self::CONDITION_FILTER_FIELD_NOT_EMPTY, 'IN', 'group_id'],
        'delivery_unit' => [self::CONDITION_FILTER_FIELD_NOT_EMPTY, 'IN', 'delivery_unit'],
        'payment_method' => [self::CONDITION_FILTER_FIELD_NOT_EMPTY, 'IN', 'payment_method'],

        // 5. Các thông tin địa lý (cardinality thấp, thường đặt cuối)
        'province_id' => [self::CONDITION_FILTER_FIELD_NOT_EMPTY, 'IN', 'province_id'],
        'district_id' => [self::CONDITION_FILTER_FIELD_NOT_EMPTY, 'IN', 'district_id'],

        // 6. Các yếu tố phụ
        'fot_id' => [self::CONDITION_FILTER_FIELD_NOT_EMPTY, 'IN', 'fot_id'],

        'package_id' => [self::CONDITION_FILTER_FIELD_NOT_EMPTY, 'IN', 'package_id'],
        'campaign_name' => [self::CONDITION_FILTER_FIELD_NOT_EMPTY, 'IN', 'campaign_name'],
    ];

    public function model()
    {
        return Order::class;
    }

    public function getUserWithFewestOrders($userCareIds)
    {
        // Tạo đối tượng Carbon cho ngày đầu tiên của tháng
        $startOfMonth = Carbon::now()->startOfMonth()->toDateTimeString();

        // Tạo đối tượng Carbon cho ngày cuối cùng của tháng
        $endOfMonth = Carbon::now()->endOfMonth()->toDateTimeString();

        return $this->makeModel()
            ->whereIn('user_care_id', $userCareIds)
            ->whereBetween('order_date', [$startOfMonth, $endOfMonth])
            ->select('user_care_id', DB::raw('COUNT(*) as order_count'))
            ->groupBy('user_care_id')
            ->orderBy('order_count')
            ->get();
    }

    public function getOrderById($id)
    {
        return $this->makeModel()->with([
            'userInfo',
            'campaignInfo',
            'provinceInfo',
            'districtInfo',
            'userCare',
            'orderProducts.packageInfo',
            'orderProducts.posmInfo'
        ])->find($id);
    }

    protected function getOrWhereConditions($params): array
    {
        return [
            [
                ['phone', 'like', "%{$params['keyword']}%"],
                ['ship_code', 'like', "%{$params['keyword']}%"],
                ['receiver_phone', 'like', "%{$params['keyword']}%"],
            ]
        ];
    }

    protected function applyAdvancedFilters($params): void
    {
        if (!empty($params['campaign_code'])) {
            $field = 'campaign_code';
            $values = (array)$params['campaign_code']; // ép kiểu chắc chắn là mảng
            $size = 500;

            $this->where(function ($query) use ($field, $values, $size) {
                foreach (array_chunk($values, $size) as $chunk) {
                    $query->orWhereIn($field, $chunk);
                }
            });
        }

        if (isset($params['money_received'])) {
            if ((int)$params['money_received'] == Order::MONEY_RECEIVED) {
                $this->where('money_received', '>=', $params['money_received']);
            } else {
                $this->where(fn($q) => $q->whereNull('money_received')->orWhere('money_received', 0));
            }
        }

        if (isset($params['return_status'])) {
            if ((int)$params['return_status'] == Order::RETURN_STATUS_RECEIVED) {
                $this->where('status_received', '>=', $params['return_status']);
            } else {
                $this->where(fn($q) => $q->whereNull('status_received')->orWhere('status_received', 0));
            }
        }
    }

    public function getOrderStatusTotals($params)
    {
        return Order::select('status', \DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->get();
    }

}

<?php

namespace App\Repositories\Order;

use App\Models\Order\DeliveryNote;
use App\Repositories\BaseRepository;
use Illuminate\Support\Facades\DB;

class DeliveryNoteRepository extends BaseRepository
{
    protected $filterFields = [
        'order_date' => 'order_date',
        'delivery_order_code' => 'delivery_order_code',
        'reference_code' => 'reference_code',
        'province_id' => 'province_id',
        'district_id' => 'district_id',
        'status' => [self::CONDITION_FILTER_FIELD_ISSET, '=', 'status']
    ];

    public function model()
    {
        return DeliveryNote::class;
    }

    public function list(array $params = [], $paginate = true)
    {

        $conditions = [];
        if (!empty($params['keyword'])) {
            $conditions['orWhere'] = [
                [
                    ['name', 'like', "%{$params['keyword']}%"],
                    ['phone', 'like', "%{$params['keyword']}%"],
                    ['delivery_order_code', 'like', "%{$params['keyword']}%"],
                    ['reference_code', 'like', "%{$params['keyword']}%"]
                ]
            ];
        }

        if (!empty($params['created_at'])) {
            $conditions['created_at'] = ['created_at', 'BETWEEN', getDayStartAndEnd($params['created_at'])];
        }
        if (!empty($params['updated_at'])) {
            $conditions['updated_at'] = ['updated_at', 'BETWEEN', getDayStartAndEnd($params['updated_at'])];
        }
        if (!empty($params['user_care_id'])) {
            $conditions['orWhereIn'] = ['user_care_id', 'IN', convertToArray($params['user_care_id'])];
        }
        if (!empty($params['created_by'])) {
            $conditions['orWhereIn'] = ['created_by', 'IN', convertToArray($params['created_by'])];
        }
        if (!empty($params['updated_by'])) {
            $conditions['orWhereIn'] = ['updated_by', 'IN', convertToArray($params['updated_by'])];
        }

        $this->filter($params)->with(['order.orderProducts.packageInfo', 'userCareId', 'provinceInfo', 'districtInfo']);
        return $paginate ?
            $this->findWherePaginate(where: $conditions, limit: $params['limit'] ?? null) :
            $this->findWhere(where: $conditions);
    }

    public function detail(int $id)
    {
        $this->with(['order.orderProducts.packageInfo', 'userCareId']);

        return $this->findWhereFirst(['id' => $id]);
    }
}

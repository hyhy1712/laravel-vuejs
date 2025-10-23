<?php

namespace App\Repositories\Order;

use App\Models\Order\OrderProduct;
use App\Repositories\BaseRepository;

class OrderProductRepository extends BaseRepository
{
    public function model()
    {
        return OrderProduct::class;
    }

    public function getByOrderId($orderId)
    {
        $conditions['sale_order_id'] = $orderId;
        return $this->findWhere(where: $conditions, orderBy: ['id' => 'desc']);
    }
}

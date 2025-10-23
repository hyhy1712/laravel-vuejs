<?php

namespace App\Services\Carriers\DTO;

use App\Enums\OrderStatus;

class CarrierWebhookData
{
    public function __construct(
        readonly public string $carrierName,
        readonly public string $orderNo,
        readonly public ?OrderStatus $orderStatus,
        readonly public string|int $carrierOrderStatus,
        readonly public float $shippingFee
    )
    {
    }

    public function toArray(): array
    {
        return [
            'carrier_name' => $this->carrierName,
            'order_no' => $this->orderNo,
            'order_status' => $this->orderStatus?->value,
            'carrier_order_status' => $this->carrierOrderStatus,
            'shipping_fee' => $this->shippingFee,
        ];
    }
}

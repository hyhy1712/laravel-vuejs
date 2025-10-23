<?php

namespace App\Services\Carriers;

use App\Services\Carriers\DTO\CarrierWebhookData;
use App\Enums\OrderStatus;

class SuperShipService extends AbstractCarrierService
{
    public function carrierName(): string
    {
        return CarrierFactory::SUPERSHIP;
    }

    public function mapOrderStatus($carrierOrderStatus): ?OrderStatus
    {
        $carrierOrderStatus = (int)$carrierOrderStatus;

        return match ($carrierOrderStatus) {
            1, 2, 3, 4, 5, 6, 7, 8, 9, 10 => OrderStatus::IN_TRANSIT,
            11 => OrderStatus::OUT_FOR_DELIVERY,
            12, 16 => OrderStatus::DELIVERED,
            14, 15 => OrderStatus::PENDING_SALES,
            17, 18, 19, 20, 21, 24 => OrderStatus::RETURNED,
            default => null
        };
    }

    protected function requiredWebhookPayloadFields(): array
    {
        return [
            'code',
            'status',
            'fshipment'
        ];
    }

    protected function carrierParseWebhookPayload(array $payload): CarrierWebhookData
    {
        $carrierOrderStatus = $payload['status'];

        return new CarrierWebhookData(
            carrierName: $this->carrierName(),
            orderNo: $payload['code'],
            orderStatus: $this->mapOrderStatus($carrierOrderStatus),
            carrierOrderStatus: $carrierOrderStatus,
            shippingFee: $payload['fshipment']
        );
    }


}

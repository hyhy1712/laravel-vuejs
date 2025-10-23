<?php

namespace App\Services\Carriers;

use App\Enums\OrderStatus;
use App\Services\Carriers\DTO\CarrierWebhookData;

class BestExpressService extends AbstractCarrierService
{
    public function carrierName(): string
    {
        return CarrierFactory::BESTEXPRESS;
    }

    public function mapOrderStatus($carrierOrderStatus): ?OrderStatus
    {
        $carrierOrderStatus = (int)$carrierOrderStatus;

        return match ($carrierOrderStatus) {
            211, 203, 202, 301, 302, 303, 304, 309 => OrderStatus::IN_TRANSIT,
            601 => OrderStatus::OUT_FOR_DELIVERY,
            666 => OrderStatus::DELIVERED,
            604 => OrderStatus::PENDING_SALES,
            605, 703, 702, 704, 705, 707, 708 => OrderStatus::RETURNED,
            default => null
        };
    }

    public function makeWebhookResponse(bool $result = true): array
    {
        return [
            'Result'=> 1,
            'Message' => self::MESSAGE_ORDER_UPDATE_SUCCESS
        ];
    }

    protected function requiredWebhookPayloadFields(): array
    {
        return [
            'code_best',
            'status',
            'total_fee'
        ];
    }

    protected function carrierParseWebhookPayload(array $payload): CarrierWebhookData
    {
        $carrierOrderStatus = $payload['status'];

        return new CarrierWebhookData(
            carrierName: $this->carrierName(),
            orderNo: $payload['code_best'],
            orderStatus: $this->mapOrderStatus($carrierOrderStatus),
            carrierOrderStatus: $carrierOrderStatus,
            shippingFee: $payload['total_fee']
        );
    }
}

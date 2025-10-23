<?php

namespace App\Services\Carriers\Contracts;

use App\Enums\OrderStatus;
use App\Services\Carriers\DTO\CarrierWebhookData;

interface CarrierServiceInterface
{
    public function carrierName(): string;

    public function mapOrderStatus($carrierOrderStatus): ?OrderStatus;

    public function parseWebhookPayload(array $payload): CarrierWebhookData;

    public function makeWebhookResponse(bool $result = true): array;
}

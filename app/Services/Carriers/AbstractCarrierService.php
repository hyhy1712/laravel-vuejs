<?php

namespace App\Services\Carriers;

use App\Exceptions\CarrierException;
use App\Services\Carriers\Contracts\CarrierServiceInterface;
use App\Services\Carriers\DTO\CarrierWebhookData;
use Illuminate\Support\Facades\Log;

abstract class AbstractCarrierService implements CarrierServiceInterface
{
    protected const MESSAGE_ORDER_UPDATE_SUCCESS = 'Order updated successfully';
    #Webhook
    abstract protected function requiredWebhookPayloadFields(): array;

    abstract protected function carrierParseWebhookPayload(array $payload): CarrierWebhookData;

    public function makeWebhookResponse(bool $result = true): array
    {
        return [
            'code' => 0,
            'message' => self::MESSAGE_ORDER_UPDATE_SUCCESS
        ];
    }

    public function parseWebhookPayload(array $payload): CarrierWebhookData
    {
        $this->validateWebhookPayload($payload);

        $data = $this->carrierParseWebhookPayload($payload);

        Log::info(
            '[Carrier Webhook] Parsed successfully',
            [
                'carrier_service' => $this->carrierName(),
                'webhook_payload' => $payload,
                'parsed_data' => $data->toArray(),
            ]
        );

        return $data;
    }

    protected function validateWebhookPayload(array $payload): void
    {
        $missing = array_diff($this->requiredWebhookPayloadFields(), array_keys($payload));

        if (!empty($missing)) {
            throw CarrierException::missingPayloadFields(
                $this->carrierName(),
                $payload,
                $missing
            );
        }
    }
    #End webhook

}

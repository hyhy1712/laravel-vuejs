<?php

namespace App\Services\External\Carrier;

use App\Enums\OrderStatus;
use App\Models\Order\Order;
use App\Repositories\Order\OrderRepository;
use App\Services\Carriers\CarrierFactory;
use App\Services\Carriers\DTO\CarrierWebhookData;
use DB;
use Log;
use Exception;

class WebhookService
{
    public function __construct(
        protected CarrierFactory  $carrierFactory,
        protected OrderRepository $orderRepository
    )
    {
    }

    public function handle(string $carrierName, array $data)
    {
        try {
            $carrierService = $this->carrierFactory->getCarrierByName($carrierName);
            $carrierWebhookData = $carrierService->parseWebhookPayload($data);
            $this->processOrder($carrierWebhookData);

            return $carrierService->makeWebhookResponse();
        } catch (\Throwable $exception) {
            Log::error($exception);
        }

        return false;
    }

    private function processOrder(CarrierWebhookData $carrierWebhookData): bool
    {
        return DB::transaction(function () use ($carrierWebhookData) {

            $order = $this->findProcessableOrder($carrierWebhookData->orderNo);
            $order->update($orderUpdateData = $this->buildOrderUpdateData($order, $carrierWebhookData));

            Log::info('[Carrier Webhook] Order update successfully',
                [
                    'order_id' => $order->id,
                    'webhook_data' => $carrierWebhookData->toArray(),
                    'update_data' => $orderUpdateData,
                ]
            );

            return true;
        });
    }

    private function findProcessableOrder(string $referenceCode): Order
    {
        $order = $this->orderRepository->orderBy('created_at', 'DESC')->findWhereForUpdate(['reference_code' => $referenceCode]);
        if (!$order) {
            throw new Exception("[Carrier Webhook] Order not found for reference code: $referenceCode");
        }

        return $order;
    }

    private function buildOrderUpdateData(Order $order, CarrierWebhookData $carrierWebhookData): array
    {
        $data = [
            'status_vc' => $carrierWebhookData->carrierOrderStatus,
            'shipping_fee' => $carrierWebhookData->shippingFee,
        ];

        $orderStatus = OrderStatus::tryFrom($order->status);
        if ($carrierWebhookData->orderStatus && (!$orderStatus || !$orderStatus->isFinalStatus())) {
            $data['status'] = $carrierWebhookData->orderStatus->value;
        }

        return $data;
    }
}

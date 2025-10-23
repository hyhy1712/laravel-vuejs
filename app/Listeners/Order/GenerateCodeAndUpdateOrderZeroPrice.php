<?php

namespace App\Listeners\Order;

use App\Services\Order\OrderZeroPriceService;

class GenerateCodeAndUpdateOrderZeroPrice
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
    }

    /**
     * Handle the event.
     */
    public function handle(object $event): void
    {
        $orderZeroPriceService = app(OrderZeroPriceService::class);

        $order = $event->order;

        $codePair = $orderZeroPriceService->generateCode($order->phone);

        $this->assignCodeToOrder($order, $codePair);

        $order->update();
    }

    private function assignCodeToOrder($order, array $codePair): void
    {
        $order->serial_number = $codePair['serial'] ?? null;
        $order->code = $codePair['code'] ?? null;
    }
}

<?php

namespace App\Events\Order;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OrderZeroPriceCreated
{
    use Dispatchable, SerializesModels;

    /**
     * Create a new event instance.
     */
    public $order;

    public function __construct($order)
    {
        $this->order = $order;
    }
}

<?php

namespace App\Http\Controllers\External\Carrier;

use App\Http\Controllers\Controller;
use App\Services\External\Carrier\WebhookService;
use Illuminate\Http\Request;

class WebhookController extends Controller
{
    public function __construct(protected WebhookService $webhookService)
    {
    }

    public function handle(Request $request, string $carrierName)
    {
        $result = $this->webhookService->handle($carrierName, $request->all());

        if ($result === false) {
            return responder()->fail("Failed to update order");
        }
        return $result;
    }
}

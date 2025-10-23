<?php

namespace App\Services\Carriers;

use App\Exceptions\CarrierException;
use App\Services\Carriers\Contracts\CarrierServiceInterface;

class CarrierFactory
{
    const SUPERSHIP = 'supership';
    const BESTEXPRESS = 'bestexpress';

    public function getCarrierByName($name): CarrierServiceInterface
    {
        return match ($name) {
            self::SUPERSHIP => app(SuperShipService::class),
            self::BESTEXPRESS => app(BestExpressService::class),
            default => throw CarrierException::unsupportedCarrier($name)
        };
    }
}

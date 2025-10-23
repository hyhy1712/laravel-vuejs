<?php

namespace App\Exceptions;

use Exception;

class CarrierException extends Exception
{
    public static function unsupportedCarrier(string $carrier): self
    {
        return new self("Unsupported carrier: $carrier");
    }

    public static function missingPayloadFields(string $carrier, array $fields, $missingFields): self
    {
        $fieldsList = implode(', ', $missingFields);
        return new self("Missing required webhook fields for carrier '$carrier': $fieldsList. Payload: " . json_encode($fields, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
    }
}

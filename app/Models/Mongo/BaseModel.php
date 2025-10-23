<?php

namespace App\Models\Mongo;

use DateTimeInterface;
use MongoDB\Laravel\Eloquent\Model;

abstract class BaseModel extends Model
{
    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }
}

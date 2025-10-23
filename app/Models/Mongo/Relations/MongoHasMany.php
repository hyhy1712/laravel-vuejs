<?php

namespace App\Models\Mongo\Relations;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MongoHasMany extends HasMany
{
    protected function whereInMethod(Model $model, $key)
    {
        return 'whereIn';
    }
}

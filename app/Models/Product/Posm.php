<?php

namespace App\Models\Product;

use App\Models\BaseModel;

class Posm extends BaseModel
{
    protected $table = 'posms';

    protected $fillable = [
        'id',
        'sku',
        'name',
        'status',
        'bitrix_posm_id'
    ];
}

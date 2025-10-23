<?php

namespace App\Models\Product;

use App\Models\BaseModel;

class ProductGroup extends BaseModel
{
    const NOT_ACTIVE = 0;
    const IS_ACTIVE = 1;

    protected $table = 'product_group';

    protected $fillable = [
        'id',
        'name',
        'code',
        'status',
        'created_by',
        'updated_by',
        'bitrix_id'
    ];
}

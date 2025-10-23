<?php

namespace App\Models\Address;

use App\Models\BaseModel;

class District extends BaseModel
{
    protected $table = 'district';

    const NOT_ACTIVE = 0;
    const IS_ACTIVE = 1;

    protected $fillable = [
        'id',
        'name',
        'type',
        'province_id',
        'district_new_id',
        'province_new_id',
        "status"
    ];
}

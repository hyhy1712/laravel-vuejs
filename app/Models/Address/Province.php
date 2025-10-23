<?php

namespace App\Models\Address;

use App\Models\BaseModel;

class Province extends BaseModel
{
    protected $table = 'province';

    const NOT_ACTIVE = 0;
    const IS_ACTIVE = 1;

    protected $fillable = [
        'id',
        'name',
        'type',
        'region',
        'status'
    ];

    public function district()
    {
        return $this->hasMany(District::class);
    }
}

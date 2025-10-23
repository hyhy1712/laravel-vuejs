<?php

namespace App\Models\Campaign;

use App\Models\BaseModel;

class Campaign extends BaseModel
{
    const NOT_ACTIVE = 0;
    const IS_ACTIVE = 1;

    protected $table = 'campaign';
    protected $fillable = [
        'id',
        'name',
        'desname',
        'code',
        'type',
        'is_active',
        'department_id',
        'source_type',
        'product',
        'sale_type',
        'campaign_type',
        'landingpage',
        'utm_team',
        'utm_media',
        'utm_source',
        'priority',
        'label',
        'created_at',
        'created_by',
        'updated_by',
        'updated_at',
    ];
}

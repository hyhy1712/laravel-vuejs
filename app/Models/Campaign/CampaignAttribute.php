<?php

namespace App\Models\Campaign;

use App\Models\BaseModel;

class CampaignAttribute extends BaseModel
{
    const NOT_ACTIVE = 0;
    const IS_ACTIVE = 1;

    protected $table = 'campaign_attribute';
    protected $fillable = [
        'id',
        'is_active',
        'type',
        'value',
        'name',
        'bitrix_campaign_id',
        'created_at',
        'updated_at',
    ];
}

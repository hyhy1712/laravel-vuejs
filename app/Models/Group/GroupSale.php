<?php

namespace App\Models\Group;

use App\Models\BaseModel;

/**
 * @property mixed name
 * @property mixed price
 */
class GroupSale extends BaseModel
{
    protected $table = 'group_sales';

    protected $fillable = [
        'id',
        'group_id',
        'user_id',
        'type',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
    ];
}

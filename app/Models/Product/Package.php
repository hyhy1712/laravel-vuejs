<?php

namespace App\Models\Product;

use App\Models\BaseModel;
use App\Models\Category;

class Package extends BaseModel
{
    protected $table = 'package';

    protected $fillable = [
        'id',
        'name',
        'type',
        'package_type',
        'price',
        'price_display',
        'is_active',
        'created_at',
        'updated_at',
        'description',
        'start_time',
        'level',
        'end_time',
        'course',
        'day'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'type');
    }
}

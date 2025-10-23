<?php

namespace App\Models\Order;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActiveCode extends Model
{
    use HasFactory;

    protected $table = 'active_code';

    protected $fillable = [
        'sale_order_id',
        'active_code',
        'serial_number',
        'product_id',
        'number_day',
        'status',
        'user_id',
        'product_code',
        'product_type',
    ];
}

<?php

namespace App\Models\Order;

use App\Models\Product\Package;
use App\Models\Product\Posm;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderProduct extends Model
{
    use HasFactory;

    protected $table = 'sale_order_product';
    protected $fillable = [
        'sale_order_id',
        'line_number',
        'product_id',
        'bitrix_product_id',
        'product_type',
        'number_day',
        'active_code',
        'serial_number',
        'price',
        'quantity',
        'discount_rate',
        'discount',
        'total',
        'upsale_extend_id',
        'is_gift',
        'product_gift',
        'created_by',
        'updated_by',
        'product_code',
        'is_gen_code',
        'tax_rate',
        'tax_value'

    ];

    public function saleOrder()
    {
        return $this->belongsTo(Order::class);
    }

    public function packageInfo()
    {
        return $this->belongsTo(Package::class, 'product_id');
    }

    public function posmInfo()
    {
        return $this->belongsTo(Posm::class, 'product_id');
    }
}

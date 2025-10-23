<?php

namespace App\Models\Order;

use App\Models\Address\District;
use App\Models\Address\Province;
use App\Models\BaseModel;
use App\Models\System\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DeliveryNote extends BaseModel
{
    use HasFactory;

    protected $table = 'delivery_notes';
    protected $fillable = [
        'name',
        'phone',
        'province_id',
        'district_id',
        'address',
        'status',
        'payment_method',
        'shipping_carrier',
        'user_care_id',
        'notes',
        'order_date',
        'delivery_order_code',
        'reference_code',
        'sale_order_id',
        'created_by',
        'updated_by',
    ];

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function userCareId()
    {
        return $this->belongsTo(User::class, 'user_care_id');
    }

    public function provinceInfo()
    {
        return $this->belongsTo(Province::class, 'province_id');
    }

    public function districtInfo()
    {
        return $this->belongsTo(District::class, 'district_id');
    }

    public function order()
    {
        return $this->belongsTo(Order::class, 'sale_order_id');
    }
}

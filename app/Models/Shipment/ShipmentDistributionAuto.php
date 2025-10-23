<?php

namespace App\Models\Shipment;

use Illuminate\Database\Eloquent\Model;

class ShipmentDistributionAuto extends Model
{
    protected $table = 'shipment_distribution_auto';

    protected $fillable = [
        'id',
        'name',
        'description',
        'reference_field',
        'operator',
        'value',
        'user_group',
        'status',
        'sort',
        'parent_id',
        'condition_json'
    ];

    public static function getAllProcessActive()
    {
        return self::where('status', 1)
            ->whereNotNull('condition_json')
            ->orderBy('sort', 'asc')
            ->get()
            ->keyBy('id');
    }

    public function shipmentChildren()
    {
        return $this->belongsTo(ShipmentDistributionAuto::class, "parent_id");
    }
}

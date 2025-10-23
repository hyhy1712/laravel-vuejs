<?php

namespace App\Models\Group;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property mixed name
 * @property mixed price
 */
class Group extends BaseModel
{
    use SoftDeletes;

    protected $table = 'group';

    protected $fillable = [
        'id',
        'name',
        'price',
        'status',
        'department_id',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
        'is_autosale',
        'is_show',
        'group_type',
        'parent_id',
        'bitrix_department_id',
        'bitrix_department_parent_id',
        'deleted_at',
        'business_unit_type',
    ];
    public function groupSales()
    {
        return $this->hasMany(\App\Models\Group\GroupSale::class, 'group_id', 'id');
    }
    public function sales()
    {
        return $this->belongsToMany(
            \App\Models\System\User::class,   // Hoặc whatever model đại diện cho Sale/User
            'group_sales',                  // Tên bảng trung gian
            'group_id',                     // Khóa ngoại của Group trong bảng trung gian
            'user_id'                       // Khóa ngoại của Sale/User trong bảng trung gian
        )->withTimestamps();
    }
}

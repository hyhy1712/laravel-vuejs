<?php

namespace App\Models\Order;

use App\Models\Address\District;
use App\Models\Address\Province;
use App\Models\Campaign\Campaign;
use App\Models\Group\Group;
use App\Models\Product\Package;
use App\Models\Product\Posm;
use App\Models\System\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    const STATUS_UNPAID = 0;
    const STATUS_PAID = 1;
    const STATUS_ARE_BEING_PAID = 2;
    const STATUS_PAYMENT_STATUS = [
        self::STATUS_UNPAID => 'unpaid',
        self::STATUS_PAID => 'paid',
        self::STATUS_ARE_BEING_PAID => 'are_being_paid',
    ];

    const NOT_YET_SHIPPED               = 0;
    const DELIVERED_SUCCESSFULLY        = 1;
    const DELIVERING                    = 2;
    const COMPLETED                     = 4;
    const RETURN                        = 5;
    const CANCELED                      = 7;
    const ORDER_CLOSED                  = 8;
    const RETRIBUTION                   = 9;
    const OVERDUE_FOR_PROCESSING        = 10;
    const WAITING_FOR_SALES_TO_PROCESS  = 11;
    const RECEPTION                     = 12;
    const SALE_CANCELED                 = 13;
    const SHIPPING                      = 14;
    const DHL_DELIVERY                  = 101;

    const MONEY_RECEIVED = 1;
    const MONEY_PENDING = 2;

    const RETURN_STATUS_RECEIVED = 1;
    const RETURN_STATUS_PENDING  = 2;
    /** fotId = 1 => đơn vị chuyển phát */
    const FOT_EXPRESS_COMPANY = 1;

    /** fotId = 2 => ship luôn */
    const FOT_SHIP_NOW = 2;

    /** fotId = 3 => tỉnh chuyển */
    const FOT_INTER_PROVINCE = 3;

    /** fotId = 4 => chuyển mã mềm */
    const FOT_MEMBER_TRANSFER = 4;

    /** fotId = 5 => nhà trường */
    const FOT_SCHOOL = 5;

    // number_of_order
    const NUMBER_OF_ORDER_DEFAULT = 1;

    // package_item
    const PACKAGE_ITEM_DEFAULT = 0;

    // money_received
    const MONEY_RECEIVED_DEFAULT = 0;

    // status
    const STATUS_DEFAULT = 0;

    // shipping_fee
    const SHIPPING_FEE_DEFAULT = 0;

    // user_care_id
    const USER_CARE_ID_DEFAULT = 1015;

    // type
    const TYPE_DEFAULT = 0;

    // sms_status
    const SMS_STATUS_DEFAULT = 0;

    // deactived
    const DEACTIVED_DEFAULT = 0;

    // price_discount
    const PRICE_DISCOUNT_DEFAULT = 0;

    // order_type
    const ORDER_TYPE_DEFAULT = 'customer';

    // payment_status
    const PAYMENT_STATUS_DEFAULT = 0;

    const BU = [
        '1' => 'EDUPIA',
        '2' => 'TUTOR',
        '3' => 'BABILALA',
        '4' => 'IELTS',
        '5' => 'OFFLINE',
        '6' => 'DỰ ÁN',
        '7' => 'UNI CLASS',
    ];

    protected $table = 'order';

    protected $fillable = [
        'id',
        'package_id',
        'package_sku',
        'bitrix_package_id',
        'package_item',
        'json_items',
        'number_of_order',
        'code',
        'number_day',
        'phone',
        'receiver_phone',
        'price',
        'percent',
        'money_received',
        'user_id',
        'order_date',
        'created_at',
        'updated_at',
        'status',
        'address',
        'status_vc',
        'status_received',
        'province_id',
        'district_id',
        'ship_code',
        'reference_code',
        'shipping_fee',
        'payment_method',
        'fot_id',
        'delivery_unit',
        'item_id',
        'item_id_2',
        'item_id_3',
        'user_care_id',
        'source',
        'course',
        'note',
        'note_cp',
        'note_tele',
        'time',
        'created_by',
        'updated_by',
        'serial_number',
        'customer_name',
        'success_at',
        'ship_at',
        'received_at',
        'type',
        'sales_team',
        'campaign_name',
        'campaign_code',
        'utm_team',
        'utm_medium_lead',
        'utm_source_lead',
        'order_no',
        'promotion_id',
        'sms_status',
        'deactived',
        'user_gh_up',
        'account_id',
        'status_dhl',
        'wait_sale_at',
        'status_hoan',
        'reship_time',
        'reship_1',
        'reship_2',
        'reship_3',
        'attach_code',
        'attach_serial',
        'gender',
        'cooperator_name',
        'code_chanel',
        'child_name',
        'group_id',
        'ad_name',
        'updated_at_new',
        'price_discount',
        'bitrix_order_id',
        'note_accounting',
        'price_bk',
        'money_received_bk',
        'crm_children_id',
        'order_type',
        'crm_contact_id',
        'payment_status',
        'total_payment',
    ];

    public function provinceInfo()
    {
        return $this->belongsTo(Province::class, 'province_id');
    }

    public function districtInfo()
    {
        return $this->belongsTo(District::class, 'district_id');
    }

    public function campaignInfo()
    {
        return $this->belongsTo(Campaign::class, 'campaign_id');
    }
    public function userInfo()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function userCare()
    {
        return $this->belongsTo(User::class, 'user_care_id');
    }

    public function package()
    {
        return $this->belongsTo(Package::class, 'package_id');
    }

    public function gift()
    {
        return $this->belongsTo(Posm::class, 'item_id');
    }
    public function gift_2()
    {
        return $this->belongsTo(Posm::class, 'item_id_2');
    }
    public function gift_3()
    {
        return $this->belongsTo(Posm::class, 'item_id_3');
    }

    public function group()
    {
        return $this->belongsTo(Group::class, 'group_id');
    }
}

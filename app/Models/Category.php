<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends BaseModel
{
    use HasFactory;

    const TYPE_COMBO = 'category_combo';
    const TYPE_SINGLE = 'category';

    const PRODUCT_GROUP_EDUPIA = 'Edupia';
    const PRODUCT_GROUP_BABILALA = 'Babilala';
    const PRODUCT_GROUP_TUTOR = 'Tutor';
    const PRODUCT_GROUP_IELTS = 'Ielts';
    const PRODUCT_EDUPIA_TUTOR_MATH = 'Edupia Tutor Math';
    const SHOW_PDF = 1;
    const HIDDEN_PDF = 0;
    const NOT_ACTIVE = 0;
    const IS_ACTIVE = 1;

    const STATUS_PDF = [
        self::SHOW_PDF => "Hiển thị PDF",
        self::HIDDEN_PDF => "Không hiển thị PDF"
    ];

    const PRODUCT_GROUPS = [
        self::PRODUCT_GROUP_EDUPIA,
        self::PRODUCT_GROUP_BABILALA,
        self::PRODUCT_GROUP_TUTOR,
        self::PRODUCT_GROUP_IELTS
    ];

    protected $table = 'categories';
    protected $fillable = [
        'name',
        'code',
        'accept_code_license',
        'type_number_license',
        'status',
        'type',
        'bitrix_category_id',
        'bitrix_category_name',
        'product',
        'is_show_pdf',
        'created_by',
        'updated_by',
        'product_name_sms',
        'product_group'
    ];
}

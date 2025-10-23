<?php

namespace App\Models\Crm3;

use App\Models\BaseModel;

class EducaSaleDealCallLog extends BaseModel
{
    protected $connection = 'mysql_crm3';

    protected $table = 'educa_sale_deal_call_log';

    const STAGE_ID_C11_1 = 'C11:1';
    const STAGE_ID_C11_3 = 'C11:3';
    const STAGE_ID_C11_4 = 'C11:4';
    const STAGE_ID_C11_5 = 'C11:5';
    const STAGE_ID_C11_7 = 'C11:7';
    const STAGE_ID_C11_LOSE = 'C11:LOSE';
    const STAGE_ID_C11_PREPARATION = 'C11:PREPARATION';
    const STAGE_ID_C11_EXECUTING = 'C11:EXECUTING';

    const CALL_STATUS_200 = '200';

    public function bVoximplantStatistic()
    {
        return $this->hasOne(VoximplantStatistic::class, 'CALL_ID', 'EXTERNAL_ID');
    }

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'ASSIGNED_BY_ID', 'ID');
    }
}

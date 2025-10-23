<?php

namespace App\Models\Crm3;

use App\Models\BaseModel;

class VoximplantStatistic extends BaseModel
{
    protected $connection = 'mysql_crm3';

    protected $table = 'b_voximplant_statistic';

    public function portalUser()
    {
        return $this->belongsTo(User::class, 'PORTAL_USER_ID', 'ID');
    }
}

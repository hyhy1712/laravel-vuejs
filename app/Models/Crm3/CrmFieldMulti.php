<?php

namespace App\Models\Crm3;

use App\Models\BaseModel;

class CrmFieldMulti extends BaseModel
{
    protected $connection = 'mysql_crm3';

    protected $table = 'b_crm_field_multi';

    const TYPE_ID_PHONE = 'PHONE';

    const ENTITY_ID_LEAD = 'LEAD';
}

<?php

namespace App\Models\Crm3;

use App\Models\BaseModel;

class CrmLead extends BaseModel
{
    protected $connection = 'mysql_crm3';

    protected $table = 'b_crm_lead';

    public function phone()
    {
        return $this->hasOne(CrmFieldMulti::class, 'ELEMENT_ID', 'ID')
            ->where('TYPE_ID', CrmFieldMulti::TYPE_ID_PHONE)
            ->where('ENTITY_ID', CrmFieldMulti::ENTITY_ID_LEAD);
    }
}

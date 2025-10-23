<?php

namespace App\Repositories\Crm3;

use App\Models\Crm3\CrmLead;
use App\Repositories\BaseRepository;

class CrmLeadRepository extends BaseRepository
{
    public function model()
    {
        return CrmLead::class;
    }
}

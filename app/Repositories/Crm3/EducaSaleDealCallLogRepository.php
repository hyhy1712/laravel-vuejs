<?php

namespace App\Repositories\Crm3;

use App\Models\Crm3\EducaSaleDealCallLog;
use App\Repositories\BaseRepository;

class EducaSaleDealCallLogRepository extends BaseRepository
{
    public function model()
    {
        return EducaSaleDealCallLog::class;
    }

}

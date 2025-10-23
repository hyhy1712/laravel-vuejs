<?php

namespace App\Repositories\Crm3;

use App\Models\Crm3\VoximplantStatistic;
use App\Repositories\BaseRepository;

class VoximplantStatisticRepository extends BaseRepository
{
    public function model()
    {
        return VoximplantStatistic::class;
    }
}

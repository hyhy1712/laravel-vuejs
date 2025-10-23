<?php

namespace App\Repositories\Ai\Analysis;

use App\Models\Ai\Analysis\AiAnalysisProblem;
use App\Repositories\BaseRepository;
use App\Repositories\Traits\Filterable;

class AiAnalysisProblemRepository extends BaseRepository
{
    use Filterable;

    public function model()
    {
        return AiAnalysisProblem::class;
    }
}

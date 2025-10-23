<?php

namespace App\Services\Ai\Analysis;

use App\Repositories\Ai\Analysis\AiAnalysisProblemRepository;

class AiAnalysisProblemService
{
    public function __construct(private AiAnalysisProblemRepository $aiAnalysisProblemRepository)
    {
    }

    public function list(
        array $params = [],
              $columns = ['*'],
              $relationShip = [],
              $orderBy = ['id' => 'desc'],
              $paginate = true,
    )
    {
        return $this->aiAnalysisProblemRepository->list($params, $columns, $relationShip, $orderBy, $paginate);
    }
}

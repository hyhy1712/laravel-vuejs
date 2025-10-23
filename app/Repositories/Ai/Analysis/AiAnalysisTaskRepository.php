<?php

namespace App\Repositories\Ai\Analysis;

use App\Models\Ai\Analysis\AiAnalysisTask;
use App\Repositories\BaseRepository;
use App\Repositories\Traits\Filterable;

class AiAnalysisTaskRepository extends BaseRepository
{
    use Filterable;

    protected $filterFields = [
        'name' => 'name',
        'created_by' => [self::CONDITION_FILTER_FIELD_NOT_EMPTY, 'IN', 'created_by'],
        'created_at' => [self::CONDITION_FILTER_FIELD_NOT_EMPTY, 'BETWEEN', 'created_at'],
        'problem_id' => 'problem_id',
        'status' => 'status'
    ];

    public function model()
    {
        return AiAnalysisTask::class;
    }

    protected function getOrWhereConditions($params): array
    {
        return [
            [
                ['name', 'like', "%{$params['keyword']}%"]
            ]
        ];
    }

    protected function getDateTimeRangeFields(): array
    {
        return [
            'created_at' => 'created_at'
        ];
    }
}

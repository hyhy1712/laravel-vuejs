<?php

namespace App\Models\Mongo\Ai\Analysis;

use App\Enums\Ai\AiAnalysisProblemEntityType;
use App\Enums\Ai\AiAnalysisTaskResultFailCode;
use App\Enums\Ai\AiAnalysisTaskResultStatus;
use App\Models\Ai\Analysis\AiAnalysisTask;
use App\Models\Mongo\BaseModel;

class AiAnalysisTaskResult extends BaseModel
{
    protected $connection = 'mongodb';

    protected $collection = 'ai_analysis_task_results';

    protected $fillable = [
        'task_id',
        'status',
        'fail_code',
        'entity_id',
        'entity_type',
        'entity_data',
        'ai_analysis'
    ];

    protected $casts = [
        'status' => AiAnalysisTaskResultStatus::class,
        'entity_type' => AiAnalysisProblemEntityType::class,
        'fail_code' => AiAnalysisTaskResultFailCode::class
    ];

    public function task()
    {
        return $this->belongsTo(AiAnalysisTask::class, 'task_id', 'id');
    }
}

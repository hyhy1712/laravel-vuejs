<?php

namespace App\Models\Ai\Analysis;

use App\Enums\Ai\AiAnalysisTaskStatus;
use App\Models\BaseModel;
use App\Models\Contracts\HasUserstamps;
use App\Models\Mongo\Ai\Analysis\AiAnalysisTaskResult;
use App\Models\Mongo\Relations\MongoHasMany;
use App\Models\System\User;

class AiAnalysisTask extends BaseModel implements HasUserstamps
{
    protected $connection = 'mysql';

    protected $fillable = [
        'name',
        'problem_id',
        'status'
    ];

    protected $casts = [
        'status' => AiAnalysisTaskStatus::class,
    ];

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function problem()
    {
        return $this->belongsTo(AiAnalysisProblem::class, 'problem_id');
    }

    public function results()
    {
        return new MongoHasMany(
            (new AiAnalysisTaskResult)->newQuery(),
            $this,
            'task_id',
            'id'
        );
    }
}

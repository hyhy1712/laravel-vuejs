<?php

namespace App\Models\Ai\Analysis;

use App\Enums\Ai\AiAnalysisProblemCode;
use App\Enums\Ai\AiAnalysisProblemEntityType;
use App\Models\BaseModel;
use App\Models\Contracts\HasUserstamps;

class AiAnalysisProblem extends BaseModel implements HasUserstamps
{
    protected $fillable = [
        'code',
        'name',
        'description',
        'entity_type'
    ];

    protected $casts = [
        'code' => AiAnalysisProblemCode::class,
        'entity_type' => AiAnalysisProblemEntityType::class
    ];
}

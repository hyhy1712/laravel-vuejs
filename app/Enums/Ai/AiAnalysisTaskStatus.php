<?php

namespace App\Enums\Ai;

enum AiAnalysisTaskStatus: string
{
    case PROCESSING = 'PROCESSING';
    case DONE = 'DONE';
}

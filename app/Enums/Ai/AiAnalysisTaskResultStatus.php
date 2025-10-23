<?php

namespace App\Enums\Ai;

enum AiAnalysisTaskResultStatus: string
{
    case CREATED = 'CREATED';
    case PROCESSING = 'PROCESSING';
    case DONE = 'DONE';
    case FAILED = 'FAILED';

    public static function finalStatuses(): array
    {
        return [
            self::DONE->value,
            self::FAILED->value,
        ];
    }
}

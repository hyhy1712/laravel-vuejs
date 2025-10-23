<?php

namespace App\Enums\Ai;

enum AiAnalysisTaskResultFailCode: string
{
    case PROCESS_EXCEPTION = 'process_exception';
    case EMPTY_CALL_LOGS = 'empty_call_logs';
    case CANT_PRODUCE_KAFKA_MESSAGE = 'cant_produce_kafka_message';
    case INVALID_LEAD = 'invalid_lead';
}

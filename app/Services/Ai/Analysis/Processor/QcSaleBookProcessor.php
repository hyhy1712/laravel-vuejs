<?php

namespace App\Services\Ai\Analysis\Processor;

use App\Models\Crm3\EducaSaleDealCallLog;
use App\Models\Mongo\Ai\Analysis\AiAnalysisTaskResult;

class QcSaleBookProcessor extends CustomerPersonaL5L6Processor
{
    protected function getKafkaProducerTopic(): string
    {
        return config('ai_analysis.kafka_topics.qc_sale_book.producer');
    }

    protected function appendWhereGetCallLogs(&$query, AiAnalysisTaskResult $taskResult)
    {
        $query->where('DEAL_ID', $taskResult->entity_id)
            ->where('CALL_STATUS', EducaSaleDealCallLog::CALL_STATUS_200)
            ->whereIn('STAGE_ID',
                [
                    EducaSaleDealCallLog::STAGE_ID_C11_PREPARATION,
                    EducaSaleDealCallLog::STAGE_ID_C11_5,
                    EducaSaleDealCallLog::STAGE_ID_C11_7,
                    EducaSaleDealCallLog::STAGE_ID_C11_EXECUTING,
                    EducaSaleDealCallLog::STAGE_ID_C11_1
                ]
            )
            ->whereRelation('bVoximplantStatistic', 'CALL_DURATION', '>=', 180);
    }

    protected function prepareTaskResultUpdateData(array $params)
    {
        $longestCall = collect($params['call_logs'])->sortByDesc('call_duration')->first();

        $updateData = [
            'entity_data' => [
                'user' => $longestCall['user'],
                'call_date' => $longestCall['call_date'],
                'department' => $longestCall['department']
            ]
        ];

        return array_replace_recursive(parent::prepareTaskResultUpdateData($params), $updateData);
    }
}

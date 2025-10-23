<?php

namespace App\Services\Ai\Analysis\Processor;

use App\Models\Crm3\EducaSaleDealCallLog;
use App\Models\Mongo\Ai\Analysis\AiAnalysisTaskResult;
use App\Repositories\Crm3\EducaSaleDealCallLogRepository;

class CustomerPersonaL5L6Processor extends BaseProcessor
{
    private EducaSaleDealCallLogRepository $educaSaleDealCallLogRepository;

    public function __construct()
    {
        $this->educaSaleDealCallLogRepository = app(EducaSaleDealCallLogRepository::class);
    }

    protected function getKafkaProducerTopic(): string
    {
        return config('ai_analysis.kafka_topics.customer_personal_l5_l6.producer');
    }

    protected function prepareParams(AiAnalysisTaskResult $taskResult): array
    {
        $queryCallLogs = $this->educaSaleDealCallLogRepository
            ->select(['ID', 'STAGE_ID', 'CALL_DATE', 'EXTERNAL_ID', 'ASSIGNED_BY_ID'])
            ->with([
                'bVoximplantStatistic:CALL_ID,PHONE_NUMBER,CALL_RECORD_URL,CALL_FAILED_CODE,CALL_DURATION',
                'assignedUser:ID,LOGIN',
                'assignedUser.departments:USER_ID,DEPARTMENT_NAME'
            ]);

        $this->appendWhereGetCallLogs($queryCallLogs, $taskResult);

        $callLogs = $queryCallLogs
            ->get()
            ->map(function ($callLog) {
                $department = $callLog->assignedUser->departments->first() ?? null;

                return [
                    'stage_id' => $callLog->STAGE_ID,
                    'call_date' => $callLog->CALL_DATE,
                    'call_id' => $callLog->EXTERNAL_ID,
                    'phone_number' => $callLog->bVoximplantStatistic?->PHONE_NUMBER,
                    'user' => $callLog->assignedUser?->LOGIN,
                    'url' => $callLog->bVoximplantStatistic?->CALL_RECORD_URL,
                    'call_failed_code' => $callLog->bVoximplantStatistic?->CALL_FAILED_CODE,
                    'call_duration' => $callLog->bVoximplantStatistic?->CALL_DURATION,
                    'department' => $department?->DEPARTMENT_NAME
                ];
            })->toArray();

        return [
            'id' => $taskResult->id,
            'deal_id' => (string)$taskResult->entity_id,
            'call_logs' => $callLogs
        ];
    }

    protected function appendWhereGetCallLogs(&$query, AiAnalysisTaskResult $taskResult)
    {
        $query->where('DEAL_ID', $taskResult->entity_id)
            ->where('CALL_STATUS', EducaSaleDealCallLog::CALL_STATUS_200)
            ->whereIn('STAGE_ID',
                [
                    EducaSaleDealCallLog::STAGE_ID_C11_3,
                    EducaSaleDealCallLog::STAGE_ID_C11_4,
                    EducaSaleDealCallLog::STAGE_ID_C11_LOSE,
                ]
            )
            ->whereRelation('bVoximplantStatistic', 'CALL_DURATION', '>=', 60);
    }
}

<?php

namespace App\Services\Ai\Analysis\Processor;

use App\Enums\Ai\AiAnalysisTaskResultFailCode;
use App\Models\Mongo\Ai\Analysis\AiAnalysisTaskResult;
use App\Repositories\Crm3\CrmLeadRepository;
use App\Repositories\Crm3\VoximplantStatisticRepository;
use Illuminate\Support\Facades\Log;

class AiQcTelemarketing extends BaseProcessor
{
    private CrmLeadRepository $crmLeadRepository;
    private VoximplantStatisticRepository $voximplantStatisticRepository;

    public function __construct()
    {
        $this->crmLeadRepository = app(CrmLeadRepository::class);
        $this->voximplantStatisticRepository = app(VoximplantStatisticRepository::class);
    }

    protected function getKafkaProducerTopic(): string
    {
        return config('ai_analysis.kafka_topics.ai_qc_telemarketing.producer');
    }

    protected function prepareParams(AiAnalysisTaskResult $taskResult): array
    {
        $lead = $this->crmLeadRepository->with('phone')->findWhereFirst(['ID' => $taskResult->entity_id]);
        if (!$lead || !isset($lead->phone->VALUE) || !isset($lead->ASSIGNED_BY_ID)) {
            Log::warning(
                '[Ai analysis][AiQcTelemarketing] Lead not found or missing phone/assigned user.',
                [
                    'task_result' => $taskResult,
                    'lead' => $lead
                ]
            );
            return [];
        }

        #If need more callLogs remove take(1)
        $callLogs = $this->voximplantStatisticRepository
            ->with('portalUser:ID,LOGIN')
            ->take(1)
            ->findWhere(
                [
                    'PHONE_NUMBER' => $lead->phone->VALUE,
                    'PORTAL_USER_ID' => $lead->ASSIGNED_BY_ID,
                    'CALL_FAILED_CODE' => 200,
                    ['CALL_DURATION', '>=', 120]
                ],
                [
                    "CALL_START_DATE" => "DESC"
                ],
                [
                    'CALL_START_DATE', 'CALL_ID', 'CALL_RECORD_URL', 'PHONE_NUMBER', 'PORTAL_USER_ID'
                ]
            )->map(function ($callLog) {
                return [
                    'call_date' => $callLog->CALL_START_DATE,
                    'call_id' => $callLog->CALL_ID,
                    'url' => $callLog->CALL_RECORD_URL,
                    'phone' => $callLog->PHONE_NUMBER,
                    'user' => $callLog->portalUser?->LOGIN
                ];
            })->toArray();

        return [
            'id' => $taskResult->id,
            'lead_id' => (string)$taskResult->entity_id,
            'call_logs' => $callLogs
        ];
    }

    protected function validateParams(array $params): bool|AiAnalysisTaskResultFailCode
    {
        if (empty($params['lead_id'])) {
            return AiAnalysisTaskResultFailCode::INVALID_LEAD;
        }

        return parent::validateParams($params);
    }

    protected function prepareTaskResultUpdateData(array $params)
    {
        $newestCall = collect($params['call_logs'])->sortByDesc('call_date')->first();

        $updateData = [
            'entity_data' => [
                'user' => $newestCall['user'],
                'call_date' => $newestCall['call_date'],
                'phone' => $newestCall['phone']
            ]
        ];

        return array_replace_recursive(parent::prepareTaskResultUpdateData($params), $updateData);
    }
}

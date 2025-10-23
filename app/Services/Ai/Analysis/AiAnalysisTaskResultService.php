<?php

namespace App\Services\Ai\Analysis;

use App\Enums\Ai\AiAnalysisTaskResultStatus;
use App\Models\Mongo\Ai\Analysis\AiAnalysisTaskResult;
use App\Services\Ai\Analysis\Processor\AiAnalysisProcessorServiceFactory;
use Illuminate\Support\Facades\Log;

class AiAnalysisTaskResultService
{
    const KEY_TOTAL_RESULTS = 'total_results';
    const KEY_DONE_RESULTS = 'done_results';

    public function __construct(private AiAnalysisProcessorServiceFactory $aiAnalysisProcessorServiceFactory)
    {
    }

    public function getList(array $conditions = [], int $perPage = null, bool $getBuilder = false)
    {
        $query = AiAnalysisTaskResult::where($conditions);

        if ($getBuilder) {
            return $query;
        }

        if ($perPage) {
            return $query->paginate($perPage);
        }

        return $query->get();
    }

    public function statStatus(array $taskIds)
    {
        $stats = AiAnalysisTaskResult::raw(function ($collection) use ($taskIds) {
            return $collection->aggregate([
                [
                    '$match' => [
                        'task_id' => ['$in' => $taskIds]
                    ]
                ],
                [
                    '$group' => [
                        '_id' => '$task_id',
                        self::KEY_TOTAL_RESULTS => ['$sum' => 1],
                        self::KEY_DONE_RESULTS => [
                            '$sum' => [
                                '$cond' => [
                                    ['$in' => ['$status', AiAnalysisTaskResultStatus::finalStatuses()]],
                                    1,
                                    0
                                ]
                            ]
                        ]
                    ]
                ]
            ]);
        });

        return collect($stats)->mapWithKeys(function ($item) {
            $id = $item['_id'];
            unset($item['_id']);
            return [$id => $item];
        })->toArray();
    }

    public function process(AiAnalysisTaskResult $taskResult): void
    {
        $taskResult->load('task.problem');

        if (!$taskResult->task || !$taskResult->task->problem) {
            Log::warning('[Ai analysis] Invalid task or problem associated with the AI analysis task result.', [
                'task_result' => $taskResult,
            ]);
            return;
        }

        $processor = $this->aiAnalysisProcessorServiceFactory->make($taskResult->task->problem->code);
        $processor->process($taskResult);
    }

    public function processKafkaResult($payload): void
    {
        $taskResult = $this->findValidTaskResult($payload);
        if (!$taskResult) {
            return;
        }

        $processor = $this->aiAnalysisProcessorServiceFactory->make($taskResult->task->problem->code);
        $processor->processKafkaResult($taskResult, $payload);
    }

    private function findValidTaskResult($kafkaPayload): ?AiAnalysisTaskResult
    {
        $taskResultId = $kafkaPayload['id'] ?? null;
        if (!$taskResultId) {
            Log::warning('[Ai analysis] Invalid payload received from Kafka. Missing task result ID.', [
                'payload' => $kafkaPayload,
            ]);
            return null;
        }

        $taskResult = AiAnalysisTaskResult::with('task.problem')->find($taskResultId);
        if (!$taskResult) {
            Log::warning('[Ai analysis] Task result not found for ID from Kafka payload.', [
                'task_result_id' => $taskResultId,
                'payload' => $kafkaPayload,
            ]);
            return null;
        }

        if ($taskResult->status !== AiAnalysisTaskResultStatus::PROCESSING) {
            Log::warning('[Ai analysis] Task result is not in processing state, skipping Kafka result processing.', [
                'task_result' => $taskResult,
                'payload' => $kafkaPayload,
            ]);
            return null;
        }

        return $taskResult;
    }
}

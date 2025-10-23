<?php

namespace App\Services\Ai\Analysis\Processor;

use App\Enums\Ai\AiAnalysisTaskResultFailCode;
use App\Enums\Ai\AiAnalysisTaskResultStatus;
use App\Jobs\Ai\Analysis\TryMarkAiAnalysisTaskDone;
use App\Models\Mongo\Ai\Analysis\AiAnalysisTaskResult;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Junges\Kafka\Facades\Kafka;
use Junges\Kafka\Message\Message;

abstract class BaseProcessor implements AiAnalysisProcessorServiceInterface
{
    abstract protected function getKafkaProducerTopic(): string;

    abstract protected function prepareParams(AiAnalysisTaskResult $taskResult): array;

    public function process(AiAnalysisTaskResult $taskResult): void
    {
        try {
            $params = $this->prepareParams($taskResult);

            $failCode = $this->validateParams($params);
            if ($failCode instanceof AiAnalysisTaskResultFailCode) {
                $this->updateFailTaskResult($taskResult, $failCode);
                return;
            }

            $this->updateTaskResultAttributes($taskResult, $params);

            $kafkaProduced = $this->produceKafka($params, $taskResult);
            if (!$kafkaProduced) {
                $this->updateFailTaskResult($taskResult, AiAnalysisTaskResultFailCode::CANT_PRODUCE_KAFKA_MESSAGE);
                return;
            }

            $this->updateProcessingTaskResult($taskResult);

        } catch (\Exception $exception) {
            Log::error($exception);
            $this->updateFailTaskResult($taskResult, AiAnalysisTaskResultFailCode::PROCESS_EXCEPTION);
        }
    }

    public function processKafkaResult(AiAnalysisTaskResult $taskResult, array $payload): void
    {
        $this->updateDoneTaskResult($taskResult, [
            'ai_analysis' => $payload['result']['analysis_result'] ?? null,
        ]);
    }

    protected function validateParams(array $params): bool|AiAnalysisTaskResultFailCode
    {
        if (empty($params['call_logs'])) {
            return AiAnalysisTaskResultFailCode::EMPTY_CALL_LOGS;
        }

        return true;
    }

    protected function updateTaskResultAttributes(AiAnalysisTaskResult $taskResult, array $params)
    {
        $updateData = $this->prepareTaskResultUpdateData($params);

        if (isset($updateData['entity_data'])) {
            $updateData['entity_data'] = array_merge(
                $taskResult->entity_data ?? [],
                $updateData['entity_data']
            );
        }

        if (!empty($updateData)) {
            $taskResult->update($updateData);
        }
    }

    protected function prepareTaskResultUpdateData(array $params)
    {
        if (!empty($params['call_logs'])) {
            return [
                'entity_data' => [
                    'call_logs' => $params['call_logs']
                ]
            ];
        }

        return [];
    }

    private function produceKafka(array $params, AiAnalysisTaskResult $taskResult): bool
    {
        $payload = $this->buildKafkaPayload($params);
        $topic = $this->getKafkaProducerTopic();

        $message = new Message(
            body: $payload,
        );

        $kafkaSent = Kafka::publish($this->getKafkaBrokers())
            ->onTopic($topic)
            ->withMessage($message)
            ->send();

        $logContext = [
            'task_result' => $taskResult->toArray(),
            'params' => $params,
            'topic' => $topic,
            'payload' => $payload
        ];

        if ($kafkaSent) {
            Log::info('[Ai analysis] Successfully produced Kafka message for task result.', $logContext);
        } else {
            Log::warning('[Ai analysis] Failed to produce Kafka message for task result.', $logContext);
        }

        return $kafkaSent;
    }

    protected function buildKafkaPayload($params)
    {
        if (!empty($params['call_logs'])) {
            $params['call_logs'] = array_map(function ($log) {
                return Arr::only($log, ['call_id', 'url', 'call_date']);
            }, $params['call_logs']);
        }

        return $params;
    }

    protected function getKafkaBrokers(): string
    {
        return config('ai_analysis.kafka_brokers');
    }

    protected function updateProcessingTaskResult(AiAnalysisTaskResult $taskResult): void
    {
        $taskResult->update([
            'status' => AiAnalysisTaskResultStatus::PROCESSING,
        ]);
    }

    protected function updateDoneTaskResult(AiAnalysisTaskResult $taskResult, array $attributes): void
    {
        $taskResult->update(array_merge($attributes, [
            'status' => AiAnalysisTaskResultStatus::DONE,
        ]));
        $this->tryMarkTaskAsDone($taskResult->task_id);
    }

    protected function updateFailTaskResult(AiAnalysisTaskResult $taskResult, AiAnalysisTaskResultFailCode $failCode): void
    {
        $taskResult->update([
            'status' => AiAnalysisTaskResultStatus::FAILED,
            'fail_code' => $failCode,
        ]);
        $this->tryMarkTaskAsDone($taskResult->task_id);
    }

    private function tryMarkTaskAsDone(int $taskId): void
    {
        TryMarkAiAnalysisTaskDone::dispatch($taskId);
    }

}

<?php

namespace App\Services\Ai\Analysis\Processor;

use App\Models\Mongo\Ai\Analysis\AiAnalysisTaskResult;

interface AiAnalysisProcessorServiceInterface
{
    public function process(AiAnalysisTaskResult $taskResult): void;

    public function processKafkaResult(AiAnalysisTaskResult $taskResult, array $payload): void;
}

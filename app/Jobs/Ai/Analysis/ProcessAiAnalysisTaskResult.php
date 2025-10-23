<?php

namespace App\Jobs\Ai\Analysis;

use App\Models\Mongo\Ai\Analysis\AiAnalysisTaskResult;
use App\Services\Ai\Analysis\AiAnalysisTaskResultService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Bus\Queueable;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessAiAnalysisTaskResult implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 1;

    public function __construct(
        private AiAnalysisTaskResult $aiAnalysisTaskResult,
    )
    {
    }

    public function handle(): void
    {
        $aiAnalysisTaskResultService = app(AiAnalysisTaskResultService::class);
        $aiAnalysisTaskResultService->process($this->aiAnalysisTaskResult);
    }
}

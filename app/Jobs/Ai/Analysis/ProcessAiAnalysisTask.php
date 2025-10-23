<?php

namespace App\Jobs\Ai\Analysis;

use App\Enums\Ai\AiAnalysisTaskResultStatus;
use App\Models\Ai\Analysis\AiAnalysisTask;
use App\Services\Ai\Analysis\AiAnalysisTaskResultService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessAiAnalysisTask implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        private AiAnalysisTask $aiAnalysisTask
    )
    {
    }

    public function handle(): void
    {
        $task = $this->aiAnalysisTask;

        $aiAnalysisTaskResultService = app(AiAnalysisTaskResultService::class);

        $taskResults = $aiAnalysisTaskResultService->getList(
            [
                'task_id' => $task->id,
                'status' => AiAnalysisTaskResultStatus::CREATED
            ],
            getBuilder: true
        );

        foreach ($taskResults->lazy(config('ai_analysis.task_result_batch_size')) as $taskResult) {
            ProcessAiAnalysisTaskResult::dispatch($taskResult)->onQueue('process_ai_analysis_task_result');
        }
    }
}

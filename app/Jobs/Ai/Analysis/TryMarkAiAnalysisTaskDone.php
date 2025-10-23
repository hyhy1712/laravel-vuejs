<?php

namespace App\Jobs\Ai\Analysis;

use App\Enums\Ai\AiAnalysisTaskStatus;
use App\Repositories\Ai\Analysis\AiAnalysisTaskRepository;
use App\Services\Ai\Analysis\AiAnalysisTaskResultService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class TryMarkAiAnalysisTaskDone implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    const LOCK_TIME = 5;
    const LOCK_KEY = 'lock_update_ai_analysis_task_status';

    /**
     * Create a new job instance.
     */
    public function __construct(private int $taskId)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $taskId = $this->taskId;
        $lockKey = $this->buildLockKey($taskId);

        Cache::lock($lockKey, self::LOCK_TIME)->block(self::LOCK_TIME, function () use ($taskId) {
            $this->tryMarkTaskAsDone($taskId);
        });
    }

    private function buildLockKey(int $taskId): string
    {
        return self::LOCK_KEY . "_$taskId";
    }

    private function tryMarkTaskAsDone(int $taskId): void
    {
        $aiAnalysisTaskResultService = app(AiAnalysisTaskResultService::class);
        $aiAnalysisTaskRepository = app(AiAnalysisTaskRepository::class);

        $statStatus = $aiAnalysisTaskResultService->statStatus([$taskId]);
        if (!isset($statStatus[$taskId])) {
            Log::warning("[TryMarkAiAnalysisTaskDone] Task ID $taskId not found in AiAnalysisTaskResult stats.");
            return;
        }

        if ($this->isTaskDone($statStatus[$taskId])) {
            $aiAnalysisTaskRepository->update(['status' => AiAnalysisTaskStatus::DONE], $taskId);
        }
    }

    private function isTaskDone(array $status): bool
    {
        return $status[AiAnalysisTaskResultService::KEY_TOTAL_RESULTS] === $status[AiAnalysisTaskResultService::KEY_DONE_RESULTS];
    }
}

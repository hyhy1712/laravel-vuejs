<?php

namespace App\Services\Ai\Analysis;

use App\Exports\Ai\Analysis\TaskResultsExport;
use App\Helpers\ExcelHelper;
use App\Imports\Ai\AiAnalysisTaskResultImport;
use App\Jobs\Ai\Analysis\ProcessAiAnalysisTask;
use App\Repositories\Ai\Analysis\AiAnalysisProblemRepository;
use App\Repositories\Ai\Analysis\AiAnalysisTaskRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;

class AiAnalysisTaskService
{
    public function __construct(
        private AiAnalysisTaskRepository    $aiAnalysisTaskRepository,
        private AiAnalysisProblemRepository $aiAnalysisProblemRepository,
        private AiAnalysisTaskResultService $aiAnalysisTaskResultService
    )
    {
    }

    public function list(
        array $params = [],
              $columns = ['*'],
              $relationShip = [],
              $orderBy = ['id' => 'desc'],
              $paginate = true,
              $isCountTaskResult = false
    )
    {
        $data = $this->aiAnalysisTaskRepository->list($params, $columns, $relationShip, $orderBy, $paginate);
        if ($isCountTaskResult) {
            $this->appendCountTaskResult($data);
        }

        return $data;
    }

    private function appendCountTaskResult(&$data)
    {
        $taskIds = $data->pluck('id')->toArray();
        $statStatus = $this->aiAnalysisTaskResultService->statStatus($taskIds);

        $data->each(function ($item) use ($statStatus) {
            $item->total_results = $statStatus[$item->id][AiAnalysisTaskResultService::KEY_TOTAL_RESULTS] ?? 0;
            $item->done_results = $statStatus[$item->id][AiAnalysisTaskResultService::KEY_DONE_RESULTS] ?? 0;
        });
    }

    public function import(array $params)
    {
        try {
            DB::connection('mysql')->beginTransaction();

            $task = $this->create($params);
            $problem = $this->aiAnalysisProblemRepository->find($params['problem_id']);

            DB::connection('mongodb')->beginTransaction();
            Excel::import(new AiAnalysisTaskResultImport($task->id, $problem->entity_type), $params['file']);
            DB::connection('mongodb')->commit();

            DB::connection('mysql')->commit();

            ProcessAiAnalysisTask::dispatch($task);

            return true;
        } catch (ValidationException $exception) {
            throw $exception;
        } catch (\Exception $exception) {
            Log::error($exception);
        }

        try {
            if (DB::connection('mongodb')->transactionLevel() > 0) {
                DB::connection('mongodb')->rollBack();
            }
            if (DB::connection('mysql')->transactionLevel() > 0) {
                DB::connection('mysql')->rollBack();
            }
        } catch (\Throwable $exception) {
            Log::error($exception);
        }

        return false;
    }

    public function export($id)
    {
        $now = Carbon::now()->format('Ymd');
        $prefixFileName = "analysis_result_{$id}_$now";

        return ExcelHelper::exportQueue(TaskResultsExport::class, $id, $prefixFileName, injectFileName: true);
    }

    public function create($params)
    {
        return $this->aiAnalysisTaskRepository->create([
            'name' => $params['task'],
            'problem_id' => $params['problem_id']
        ]);
    }
}

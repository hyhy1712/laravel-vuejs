<?php

namespace App\Http\Controllers\Ai\Analysis;

use App\Http\Controllers\Controller;
use App\Services\Ai\Analysis\AiAnalysisTaskService;
use Illuminate\Http\Request;

class AiAnalysisTaskController extends Controller
{
    public function __construct(private AiAnalysisTaskService $aiAnalysisTaskService)
    {
    }

    public function index(Request $request)
    {
        return responder()->success($this->aiAnalysisTaskService->list(
            $request->all(),
            relationShip: [
                'createdBy' => fn($query) => $query->select(['id', 'username']),
                'problem' => fn($query) => $query->select(['id', 'name'])
            ],
            isCountTaskResult: true
        ));
    }

    public function import(Request $request)
    {
        $this->validate(
            $request,
            [
                'file' => 'required|file|mimes:csv,xlsx,xls',
                'task' => 'required|string|max:200',
                'problem_id' => 'required|exists:ai_analysis_problems,id',
            ]
        );

        $result = $this->aiAnalysisTaskService->import($request->all());

        if ($result) {
            return responder()->success();
        }
        return responder()->fail();

    }

    public function export(Request $request)
    {
        $this->validate($request, ['id' => 'required|exists:ai_analysis_tasks,id']);

        $export = $this->aiAnalysisTaskService->export($request->id);

        return responder()->success($export);
    }
}

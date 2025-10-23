<?php

namespace App\Http\Controllers\Ai\Analysis;

use App\Http\Controllers\Controller;
use App\Services\Ai\Analysis\AiAnalysisProblemService;
use Illuminate\Http\Request;

class AiAnalysisProblemController extends Controller
{
    public function __construct(private AiAnalysisProblemService $aiAnalysisProblemService)
    {
    }

    public function options(Request $request)
    {
        return responder()->success($this->aiAnalysisProblemService->list($request->all(), ['id', 'name'], paginate: false));
    }
}

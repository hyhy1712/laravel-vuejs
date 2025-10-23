<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Http\Requests\Products\PosmCreateRequest;
use App\Http\Requests\Products\PosmUpdateRequest;
use App\Services\Product\PosmService;
use Illuminate\Http\Request;

class PosmController extends Controller
{
    public function __construct(public PosmService $posmService)
    {
    }
    public function index(Request $request)
    {
        return responder()->success($this->posmService->list($request->all()));
    }

    public function options(Request $request)
    {
        return responder()->success($this->posmService->list($request->all(), ['id', 'name'], paginate: false));
    }

    public function store(PosmCreateRequest $request)
    {
        $user = $this->posmService->create($request->all());
        if ($user) {
            return responder()->success();
        }
        return responder()->fail();
    }

    public function show($id)
    {
        return responder()->success($this->posmService->detail($id));
    }

    public function update(PosmUpdateRequest $request, $id)
    {

        $user = $this->posmService->update($id, $request->all());
        if ($user) {
            return responder()->success();
        }
        return responder()->fail();
    }

    public function activate($id)
    {
        $this->posmService->activate($id);
        return responder()->success();
    }

    public function deactivate($id)
    {
        $this->posmService->deactivate($id);
        return responder()->success();
    }
}

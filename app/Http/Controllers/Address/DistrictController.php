<?php

namespace App\Http\Controllers\Address;

use App\Http\Controllers\Controller;
use App\Services\Address\DistrictService;
use App\Http\Requests\Address\DistrictCreateRequest;
use App\Http\Requests\Address\DistrictUpdateRequest;
use Illuminate\Http\Request;

class DistrictController extends Controller
{
    public function __construct(public DistrictService $districtService)
    {
    }

    public function options(Request $request)
    {
        return responder()->success($this->districtService->list($request->all(), ['id', 'name', 'status'], paginate: false));
    }

    public function index(Request $request)
    {
        return responder()->success($this->districtService->list($request->all()));
    }

    public function store(DistrictCreateRequest $request)
    {
        $user = $this->districtService->create($request->all());
        if ($user) {
            return responder()->success();
        }
        return responder()->fail();
    }

    public function show($id)
    {
        return responder()->success($this->districtService->detail($id));
    }

    public function update(DistrictUpdateRequest $request, $id)
    {

        $user = $this->districtService->update($id, $request->all());
        if ($user) {
            return responder()->success();
        }
        return responder()->fail();
    }

    public function activate($id)
    {
        $this->districtService->activate($id);
        return responder()->success();
    }

    public function deactivate($id)
    {
        $this->districtService->deactivate($id);
        return responder()->success();
    }
}

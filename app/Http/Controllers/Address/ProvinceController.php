<?php

namespace App\Http\Controllers\Address;

use App\Http\Controllers\Controller;
use App\Services\Address\ProvinceService;
use Illuminate\Http\Request;
use App\Http\Requests\Address\ProvinceCreateRequest;
use App\Http\Requests\Address\ProvinceUpdateRequest;

class ProvinceController extends Controller
{
    public function __construct( public ProvinceService $provinceService)
    {
    }
    public function  index(Request $request){
        return responder()->success($this->provinceService->list($request->all()));
    }

    public function options(Request $request)
    {
        return responder()->success($this->provinceService->list($request->all(), ['id', 'name', 'status'], paginate: false));
    }
    public function store(ProvinceCreateRequest $request)
    {
        $province = $this->provinceService->create($request->all());
        if ($province) {
            return responder()->success();
        }
        return responder()->fail();
    }

    public function show($id)
    {
        return responder()->success($this->provinceService->detail($id));
    }

    public function update(ProvinceUpdateRequest $request, $id)
    {

        $province = $this->provinceService->update($id, $request->all());
        if ($province) {
            return responder()->success();
        }
        return responder()->fail();
    }

    public function activate($id)
    {
        $this->provinceService->activate($id);
        return responder()->success();
    }

    public function deactivate($id)
    {
        $this->provinceService->deactivate($id);
        return responder()->success();
    }

}

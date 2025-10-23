<?php

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

abstract class MasterDataController extends Controller
{
    protected object $service;

    const NOT_ACTIVE = 0;
    const IS_ACTIVE = 1;

    // Override cột columns trong controller con nếu cần
    protected array $optionColumns = ['id', 'name'];

    public function __construct()
    {
        $this->service = $this->getService();
    }

    abstract protected function getService(): object;

    public function index(Request $request)
    {
        return responder()->success(
            $this->service->list($request->all())
        );
    }

    public function options(Request $request)
    {
        return responder()->success(
            $this->service->list($request->all(), $this->optionColumns, paginate: false)
        );
    }

    public function create($request)
    {
        return $this->service->create($request->all())
            ? responder()->success()
            : responder()->fail();
    }

    public function edit($request, $id)
    {
        return $this->service->update($id, $request->all())
            ? responder()->success()
            : responder()->fail();
    }


    public function show($id)
    {
        return responder()->success(
            $this->service->detail($id)
        );
    }

    public function activate($id)
    {
        $this->service->activate($id);
        return responder()->success();
    }

    public function deactivate($id)
    {
        $this->service->deactivate($id);
        return responder()->success();
    }
}

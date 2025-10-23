<?php

namespace App\Http\Controllers\System;

use App\Http\Controllers\Controller;
use App\Http\Requests\System\UserCreateRequest;
use App\Http\Requests\System\UserUpdateRequest;
use App\Services\System\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    private $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function index(Request $request)
    {
        return responder()->success($this->userService->list($request->all(), relationShip: ['groups']));
    }

    public function store(UserCreateRequest $request)
    {
        $user = $this->userService->create($request->all());
        if ($user) {
            return responder()->success();
        }
        return responder()->fail();
    }

    public function show($id)
    {
        return responder()->success($this->userService->detail($id));
    }

    public function update(UserUpdateRequest $request, $id)
    {
        $user = $this->userService->update($id, $request->all());
        if ($user) {
            return responder()->success();
        }
        return responder()->fail();
    }

    public function export(Request $request)
    {
        $export = $this->userService->export($request->only(['filter', 'file_extension']));
        return responder()->success($export);
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file'],
        ]);

        $import = $this->userService->import($request->file('file'));
        return responder()->success($import);
    }

    public function getUserSale()
    {
        return responder()->success($this->userService->getUserSale());
    }

    public function all()
    {
        return responder()->success($this->userService->all(['id', 'name', 'username']));
    }

    public function options(Request $request)
    {
        return responder()->success($this->userService->list($request->all(), columns: ['id', 'name', 'username'], paginate: false));
    }
}

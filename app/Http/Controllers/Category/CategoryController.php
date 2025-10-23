<?php

namespace App\Http\Controllers\Category;

use App\Http\Controllers\Controller;
use App\Services\CategoryService;
use App\Http\Requests\Categories\CreateRequest;
use App\Http\Requests\Categories\UpdateRequest;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * @param CategoryService $categoryService
     */

    public function __construct(public CategoryService $categoryService)
    {
    }

    public function options(Request $request)
    {
        return responder()->success($this->categoryService->list($request->all(), columns: ['id', 'name'], paginate: false));
    }

    public function index(Request $request)
    {
        return responder()->success($this->categoryService->list($request->all()));
    }

    public function store(CreateRequest $request)
    {
        $category = $this->categoryService->create($request->all());
        if ($category) {
            return responder()->success();
        }
        return responder()->fail();
    }
    public function update(UpdateRequest $request, $id)
    {

        $category = $this->categoryService->update($id, $request->all());
        if ($category) {
            return responder()->success();
        }
        return responder()->fail();
    }

    public function show($id)
    {
        return responder()->success($this->categoryService->detail($id));
    }

    public function activate($id)
    {
        $this->categoryService->activate($id);
        return responder()->success();
    }

    public function deactivate($id)
    {
        $this->categoryService->deactivate($id);
        return responder()->success();
    }
}

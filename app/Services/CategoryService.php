<?php

namespace App\Services;


use App\Repositories\CategoryRepository;
use App\Models\Category;
use Log;
use DB;

class CategoryService
{
    public function __construct(private CategoryRepository $categoryRepository)
    {
    }

    public function list(array $params = [], $columns = ['*'], $relationShip = [], $orderBy = ['id' => 'desc'], $paginate = true)
    {
        return $this->categoryRepository->list($params, $columns, $relationShip, $orderBy, $paginate);
    }

    public function create(array $data)
    {
        try {
            DB::beginTransaction();
            /** @var Category $category */
            $data['status'] =   (int) ($data['status'] ?? 0) === 1 ? 1 : 0;
            $data['product_group'] = 'Edupia';
            $this->categoryRepository->create($data);

            DB::commit();
            return true;
        } catch (\Throwable $exception) {
            Log::error($exception);
        }
        DB::rollBack();
        return false;
    }

    public function detail($id)
    {
        return $this->categoryRepository->findWhereFirst(['id' => $id]);
    }

    public function update($id, array $data)
    {
        try {
            DB::beginTransaction();

            /** @var Category $category */
            $data['status'] =   (int) ($data['status'] ?? 0) === 1 ? 1 : 0;
           $this->categoryRepository->update($data, $id);

            DB::commit();

            return true;
        } catch (\Throwable $exception) {
            Log::error($exception);
        }
        DB::rollBack();
        return false;
    }
    
    public function activate($id)
    {
        return $this->categoryRepository->update(['status' => Category::IS_ACTIVE], $id);
    }

    public function deactivate($id)
    {
        return $this->categoryRepository->update(['status' => Category::NOT_ACTIVE], $id);
    }
}

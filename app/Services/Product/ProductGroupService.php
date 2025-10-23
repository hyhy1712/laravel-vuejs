<?php

namespace App\Services\Product;

use App\Repositories\Product\ProductGroupRepository;
use App\Models\Product\ProductGroup;
use Log;
use DB;

class ProductGroupService
{
    public function __construct(public ProductGroupRepository $productGroupRepository)
    {
    }

    public function list(array $params = [], $columns = ['*'], $relationShip = [], $orderBy = ['id' => 'desc'], $paginate = true)
    {
        return $this->productGroupRepository->list($params, $columns, $relationShip, $orderBy, $paginate);
    }

    public function create(array $params)
    {
        try {
            /** @var ProductGroupRepository $productGroupRepository */
            //todo   'status' => $params['status'] ?? false,
            $this->productGroupRepository->create([
                'name' => $params['name'],
                'code' => $params['code'],
                'bitrix_id' => $params['bitrix_id'] ?? null,
                'status' => (int)($params['status'] ?? 0) === 1 ? 1 : 0,
                'created_by' => auth()->user()->id,
            ]);

            return true;
        } catch (\Throwable $exception) {

            Log::error($exception);
        }
        return false;
    }

    public function detail($id)
    {
        return $this->productGroupRepository->findWhereFirst(['id' => $id]);
    }

    public function update($id, array $params)
    {
        try {
            //todo   'status' => $params['status'] ?? false,
            /** @var ProductGroupRepository $productGroupRepository */
            $params['status'] = (int)($params['status'] ?? 0) === 1 ? 1 : 0;
            $params['bitrix_id'] = $params['bitrix_id'] ?? null;
            $params['updated_by'] = auth()->user()->id;
            $this->productGroupRepository->update($params, $id);
            return true;
        } catch (\Throwable $exception) {
            Log::error($exception);
        }
        return false;
    }

    public function activate($id)
    {
        return $this->productGroupRepository->update(['status' => ProductGroup::IS_ACTIVE], $id);
    }

    public function deactivate($id)
    {
        return $this->productGroupRepository->update(['status' => ProductGroup::NOT_ACTIVE], $id);
    }
}

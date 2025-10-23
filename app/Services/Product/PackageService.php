<?php

namespace App\Services\Product;

use Log;
use DB;
use App\Repositories\Product\PackageRepository;

class PackageService
{
    public function __construct(public PackageRepository $packageRepository)
    {
    }

    public function list(array $params = [], $columns = ['*'], $relationShip = [], $orderBy = ['id' => 'desc'], $paginate = true)
    {
        $relationShip = ['category'];
        return $this->packageRepository->list($params, $columns, $relationShip, $orderBy, $paginate);
    }

    public function updateStatus($id, $status)
    {
        return $this->packageRepository->update(['is_active' => $status], $id);
    }

    public function create(array $params)
    {
        try {
            //todo   'status' => $params['status'] ?? false,
            $this->packageRepository->create(array_merge([
                'is_active' => (int)($params['is_active'] ?? 0) === 1 ? 1 : 0,
                'price' => (float)($params['price'] ?? 0)
            ], $params));

            DB::commit();
            return true;
        } catch (\Throwable $exception) {

            Log::error($exception);
        }
        return false;
    }

    public function detail($id)
    {
        return $this->packageRepository->findWhereFirst(['id' => $id]);
    }

    public function update($id, array $params)
    {
        try {
            //todo   'status' => $params['status'] ?? false,
            $params['is_active'] = (int)($params['is_active'] ?? 0) === 1 ? 1 : 0;
            $params['price'] = (float)($params['price'] ?? 0);
            $this->packageRepository->update($params, $id);

            return true;
        } catch (\Throwable $exception) {
            Log::error($exception);
        }

        return false;
    }

    public function activate($id)
    {
        return $this->packageRepository->update(['is_active' => 1], $id);
    }

    public function deactivate($id)
    {
        return $this->packageRepository->update(['is_active' => 0], $id);
    }

    public function getCategoryProductsMapByPackageIds(array $packageIds): array
    {
        return $this->packageRepository
            ->with('category')
            ->whereIn('id', $packageIds)
            ->get()
            ->mapWithKeys(function ($package) {
                return [
                    $package->id => $package->category->product ?? null
                ];
            })
            ->toArray();
    }

}

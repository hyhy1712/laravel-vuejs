<?php

namespace App\Services\Address;


use App\Repositories\Address\ProvinceRepository;
use App\Models\Address\Province;
use Log;
use DB;
class ProvinceService
{
    public function __construct(public ProvinceRepository $provinceRepository)
    {
    }

    public function list(array $params = [], $columns = ['*'], $relationShip = [], $orderBy = ['id' => 'desc'], $paginate = true)
    {
        return $this->provinceRepository->list($params, $columns, $relationShip, $orderBy, $paginate);
    }
    public function create(array $params)
    {
        try {
            DB::beginTransaction();
            /** @var Province $province */
            $this->provinceRepository->create([
                'name' => $params['name'],
                'type' => $params['type'],
                'status' =>  (int) ($params['status'] ?? 0) === 1 ? 1 : 0
            ]);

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
        return $this->provinceRepository->findWhereFirst(['id' => $id]);
    }

    public function update($id, array $params)
    {
        try {
            DB::beginTransaction();

            /** @var Province $province */
            $params['status'] =   (int) ($params['status'] ?? 0) === 1 ? 1 : 0;
           $this->provinceRepository->update($params, $id);

            DB::commit();

            return true;
        } catch (\Throwable $exception) {
            Log::error($exception);
        }
        DB::rollBack();
        return false;
    }

    public function getIdProvinceByRegion($region)
    {
        $provinces = $this->provinceRepository->getProvinceByRegion($region);
        if(!empty($provinces)){
            return $provinces->pluck('id')->toArray();
        }
        return [];

    }

    public function activate($id)
    {
        return $this->provinceRepository->update(['status' => Province::IS_ACTIVE], $id);
    }

    public function deactivate($id)
    {
        return $this->provinceRepository->update(['status' => Province::NOT_ACTIVE], $id);
    }
}

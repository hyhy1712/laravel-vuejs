<?php

namespace App\Services\Address;

use App\Repositories\Address\DistrictRepository;
use App\Models\Address\District;
use Log;
use DB;

class DistrictService
{
    public function __construct(public DistrictRepository $districtRepository)
    {
    }

    public function list(array $params = [], $columns = ['*'], $relationShip = [], $orderBy = ['id' => 'desc'], $paginate = true)
    {
        return $this->districtRepository->list($params, $columns, $relationShip, $orderBy, $paginate);
    }

    public function create(array $params)
    {
        try {
            DB::beginTransaction();

            /** @var District $district */
            $this->districtRepository->create([
                'name' => $params['name'],
                'type' => $params['type'],
                'status' =>  (int) ($params['status'] ?? 0) === 1 ? 1 : 0,
                'province_id' => $params['province_id']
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
        return $this->districtRepository->findWhereFirst(['id' => $id]);
    }

    public function update($id, array $params)
    {
        try {
            DB::beginTransaction();

            /** @var District $district */
            $params['status'] =   (int) ($params['status'] ?? 0) === 1 ? 1 : 0;
            $this->districtRepository->update($params, $id);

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
        return $this->districtRepository->update(['status' => District::IS_ACTIVE], $id);
    }

    public function deactivate($id)
    {
        return $this->districtRepository->update(['status' => District::NOT_ACTIVE], $id);
    }
}

<?php

namespace App\Services\Product;


use App\Repositories\Product\PosmRepository;
use App\Models\Address\Province;
use Log;
use DB;

class PosmService
{
    public function __construct(public PosmRepository $posmRepository)
    {
    }

    public function list(array $params = [], $columns = ['*'], $relationShip = [], $orderBy = ['id' => 'desc'], $paginate = true)
    {
        return $this->posmRepository->list($params, $columns, $relationShip, $orderBy, $paginate);
    }

    public function create(array $params)
    {
        try {
            DB::beginTransaction();
            /** @var Posm $Posm */
            $this->posmRepository->create([
                'name' => $params['name'],
                'bitrix_posm_id' => $params['bitrix_posm_id'] ?? null,
                'status' => (int)($params['status'] ?? 0) === 1 ? 1 : 0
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
        return $this->posmRepository->findWhereFirst(['id' => $id]);
    }

    public function update($id, array $params)
    {
        try {
            DB::beginTransaction();

            /** @var Posm $Posm */
            $params['status'] = (int)($params['status'] ?? 0) === 1 ? 1 : 0;
            $params['bitrix_posm_id'] = $params['bitrix_posm_id'] ?? null;
            $this->posmRepository->update($params, $id);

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
        return $this->posmRepository->update(['status' => Province::IS_ACTIVE], $id);
    }

    public function deactivate($id)
    {
        return $this->posmRepository->update(['status' => Province::NOT_ACTIVE], $id);
    }
}

<?php

namespace App\Services\Campaign;


use App\Repositories\Campaign\CampaignRepository;
use App\Models\Campaign\Campaign;
use Log;
use DB;

class CampaignService
{
    public function __construct(private CampaignRepository $campaignRepository) {}

    public function list(array $params = [], $columns = ['*'], $relationShip = [], $orderBy = ['id' => 'desc'], $paginate = true)
    {
        return $this->campaignRepository->list($params, $columns, $relationShip, $orderBy, $paginate);
    }

    public function create(array $data)
    {
        try {
            DB::beginTransaction();
            /** @var Campaign $campaign */
            $data['is_active'] =   (int) ($data['is_active'] ?? 0) === 1 ? 1 : 0;

            $this->campaignRepository->create($data);

            DB::commit();
            return true;
        } catch (\Throwable $exception) {
            Log::error($exception);
        }
        DB::rollBack();
        return false;
    }

    public function update($id, array $data)
    {
        try {
            DB::beginTransaction();

            /** @var Campaign $campaign */
            $data['is_active'] =   (int) ($data['is_active'] ?? 0) === 1 ? 1 : 0;
            $this->campaignRepository->update($data, $id);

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
        return $this->campaignRepository->findWhereFirst(['id' => $id]);
    }

    public function activate($id)
    {
        return $this->campaignRepository->update(['is_active' => Campaign::IS_ACTIVE], $id);
    }

    public function deactivate($id)
    {
        return $this->campaignRepository->update(['is_active' => Campaign::NOT_ACTIVE], $id);
    }
}

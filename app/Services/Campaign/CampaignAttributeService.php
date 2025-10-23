<?php

namespace App\Services\Campaign;


use App\Repositories\Campaign\CampaignAttributeRepository;
use App\Models\Campaign\CampaignAttribute;

class CampaignAttributeService
{
    public function __construct(private CampaignAttributeRepository $campaignAttributeRepository)
    {
    }

    public function list(array $params = [], $columns = ['*'], $relationShip = [], $orderBy = ['id' => 'desc'], $paginate = true)
    {
        return $this->campaignAttributeRepository->list($params, $columns, $relationShip, $orderBy, $paginate);
    }

    public function activate($id)
    {
        return $this->campaignAttributeRepository->update(['is_active' => CampaignAttribute::IS_ACTIVE], $id);
    }

    public function deactivate($id)
    {
        return $this->campaignAttributeRepository->update(['is_active' => CampaignAttribute::NOT_ACTIVE], $id);
    }
}

<?php

namespace App\Services\Group;

use App\Repositories\Group\GroupSaleRepository;
use Log;

class GroupSaleService
{
    public function __construct(private GroupSaleRepository $groupSaleRepository)
    {
    }

    public function getGroupSaleByUserId($userId)
    {
        return $this->groupSaleRepository->findWhereFirst(['user_id' => $userId]);
    }
}

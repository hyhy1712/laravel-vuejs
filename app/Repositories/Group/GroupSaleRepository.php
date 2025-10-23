<?php

namespace App\Repositories\Group;

use App\Models\Group\GroupSale;
use App\Repositories\BaseRepository;
use App\Repositories\Traits\Filterable;

class GroupSaleRepository extends BaseRepository
{
    use Filterable;

    protected $filterFields = [];

    public function model()
    {
        return GroupSale::class;
    }
}


<?php

namespace App\Repositories\Product;

use App\Models\Product\Posm;
use App\Repositories\BaseRepository;
use App\Repositories\Traits\Filterable;

class PosmRepository extends BaseRepository
{
    protected $filterFields = [
        'status' => 'status',
        'bitrix_posm_id' => 'bitrix_posm_id'
    ];
    use Filterable;
    public function model()
    {
        return Posm::class;
    }

    protected function applyAdvancedFilters($params): void
    {
    }

    protected function getOrWhereConditions($params): array
    {
        return [
            [
                ['name', 'like', "%{$params['keyword']}%"],
                ['id', 'like', "%{$params['keyword']}%"],
            ]
        ];
    }
}


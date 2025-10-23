<?php

namespace App\Repositories\Address;

use App\Models\Address\Province;
use App\Repositories\BaseRepository;
use App\Repositories\Traits\Filterable;

class ProvinceRepository extends BaseRepository
{
    protected $filterFields = [
        'status' => 'status'
    ];
    use Filterable;
    public function model()
    {
        return Province::class;
    }

    protected function applyAdvancedFilters($params): void
    {
    }

    public function getProvinceByRegion($region)
    {
        $conditions['region'] = $region;
        return  $this->findWhere(where: $conditions, orderBy: ['id' => 'desc']);
    }

    protected function getOrWhereConditions($params): array
    {
        return [
            [
                ['name', 'like', "%{$params['keyword']}%"],
            ]
        ];
    }
}


<?php

namespace App\Repositories\Address;

use App\Models\Address\District;
use App\Repositories\BaseRepository;
use App\Repositories\Traits\Filterable;

class DistrictRepository extends BaseRepository
{
    protected $filterFields = [
        'status' => 'status',
        'province_id' => 'province_id'
    ];

    use Filterable;
    public function model()
    {
        return District::class;
    }

    protected function applyAdvancedFilters($params): void
    {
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


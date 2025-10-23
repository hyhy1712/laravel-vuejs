<?php

namespace App\Repositories\Product;

use App\Models\Product\Package;
use App\Repositories\BaseRepository;
use App\Repositories\Traits\Filterable;

class PackageRepository extends BaseRepository
{
    use Filterable;

    protected $filterFields = [
        'is_active' => 'is_active',
        'type' => 'type',
        'price' => 'price',
        'day' => 'day',
        'start_time' => [self::CONDITION_FILTER_FIELD_ISSET, 'DATE', 'start_time'],
        'end_time' => [self::CONDITION_FILTER_FIELD_ISSET, 'DATE', 'end_time'],
        'created_at' => [self::CONDITION_FILTER_FIELD_ISSET, 'DATE', 'created_at'],
        'updated_at' => [self::CONDITION_FILTER_FIELD_ISSET, 'DATE', 'updated_at'],
        'id' => [self::CONDITION_FILTER_FIELD_NOT_EMPTY, 'IN', 'id'],
        'name' => [self::CONDITION_FILTER_FIELD_NOT_EMPTY, 'like', '%name%'],
    ];

    public function model()
    {
        return Package::class;
    }

    protected function getOrWhereConditions($params): array
    {
        return [
            [
                ['name', 'like', "%{$params['keyword']}%"]
            ]
        ];
    }
}

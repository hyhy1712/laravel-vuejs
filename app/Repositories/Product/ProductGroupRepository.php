<?php

namespace App\Repositories\Product;

use App\Models\Product\ProductGroup;
use App\Repositories\BaseRepository;
use App\Repositories\Traits\Filterable;

class ProductGroupRepository extends BaseRepository
{
    use Filterable;

    protected $filterFields = [
        'status' => 'status',
        'created_at' => [self::CONDITION_FILTER_FIELD_ISSET, 'DATE', 'created_at'],
        'updated_at' => [self::CONDITION_FILTER_FIELD_ISSET, 'DATE', 'updated_at'],
    ];
    public function model()
    {
        return ProductGroup::class;
    }
    protected function getOrWhereConditions($params): array
    {
        return [
            [
                ['name', 'like', "%{$params['keyword']}%"],
                ['id', 'like', "%{$params['keyword']}%"],
                ['code', 'like', "%{$params['keyword']}%"],
            ]
        ];
    }
}

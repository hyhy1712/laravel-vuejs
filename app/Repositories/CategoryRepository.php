<?php

namespace App\Repositories;

use App\Models\Category;
use App\Repositories\BaseRepository;
use App\Repositories\Traits\Filterable;

class CategoryRepository extends BaseRepository
{
    use Filterable;

    protected $filterFields = [
        'status' => 'status',
        'created_at' => [self::CONDITION_FILTER_FIELD_ISSET, 'DATE', 'created_at'],
        'updated_at' => [self::CONDITION_FILTER_FIELD_ISSET, 'DATE', 'updated_at'],
    ];

    public function model()
    {
        return Category::class;
    }

    protected function getOrWhereConditions($params): array
    {
        return [
            [
                ['name', 'like', "%{$params['keyword']}%"],
                ['code', 'like', "%{$params['keyword']}%"],
            ]
        ];
    }
    
}

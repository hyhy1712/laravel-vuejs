<?php

namespace App\Repositories\System;

use App\Models\System\Role;
use App\Repositories\BaseRepository;
use App\Repositories\Traits\Filterable;

class RoleRepository extends BaseRepository
{
    use Filterable;

    protected $filterFields = [
        'name' => 'name',
        'display_name' => 'display_name',
        'is_active' => [self::CONDITION_FILTER_FIELD_ISSET, '=', 'is_active'],
    ];

    public function model()
    {
        return Role::class;
    }

    protected function getOrWhereConditions($params): array
    {
        return [
            [
                ['name', 'like', "%{$params['keyword']}%"],
                ['display_name', 'like', "%{$params['keyword']}%"]
            ]
        ];
    }
}

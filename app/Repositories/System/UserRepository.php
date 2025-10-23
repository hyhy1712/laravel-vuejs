<?php

namespace App\Repositories\System;

use App\Models\System\User;
use App\Repositories\BaseRepository;
use App\Repositories\Traits\Filterable;

class UserRepository extends BaseRepository
{
    use Filterable;

    protected $filterFields = [
        'name' => 'name',
        'username' => 'username',
        'gtc_extension' => 'gtc_extension',
        'email' => 'email',
        'status' => [self::CONDITION_FILTER_FIELD_ISSET, '=', 'status'],
        'call_center' => [self::CONDITION_FILTER_FIELD_NOT_EMPTY, 'IN', 'call_center'],
        'id' => [self::CONDITION_FILTER_FIELD_NOT_EMPTY, 'IN', 'id'],
    ];

    public function model()
    {
        return User::class;
    }

    protected function getOrWhereConditions($params): array
    {
        $conditions = [
            ['name', 'like', "%{$params['keyword']}%"],
            ['username', 'like', "%{$params['keyword']}%"],
        ];

        if (is_numeric($params['keyword'])) {
            $conditions['gtc_extension'] = (int)$params['keyword'];
        }

        return [$conditions];
    }

    protected function applyAdvancedFilters($params): void
    {
        if (!empty($params['department'])) {
            $this->whereHas('groups', function ($query) use ($params) {
                $query->whereIn('group_id', $params['department']);
            });
        }

        if (!empty($params['role'])) {
            $this->whereHas('roles', function ($query) use ($params) {
                $query->whereIn('role_id', $params['role']);
            });
        }
    }
}

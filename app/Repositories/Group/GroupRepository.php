<?php

namespace App\Repositories\Group;

use App\Models\Group\Group;
use App\Repositories\BaseRepository;
use App\Repositories\Traits\Filterable;

class GroupRepository extends BaseRepository
{
    use Filterable;

    protected $filterFields = [
        'status' => 'status',
        'business_unit_type' => [self::CONDITION_FILTER_FIELD_NOT_EMPTY, 'IN', 'business_unit_type'],
        'created_at' => [self::CONDITION_FILTER_FIELD_ISSET, 'DATE', 'created_at'],
        'updated_at' => [self::CONDITION_FILTER_FIELD_ISSET, 'DATE', 'updated_at'],
    ];

    public function model()
    {
        return Group::class;
    }

    protected function getOrWhereConditions($params): array
    {
        return [
            [
                ['name', 'like', "%{$params['keyword']}%"]
            ]
        ];
    }

    public function detail($id)
    {
        $groupData = $this->with('sales')
            ->findWhereFirst(['id' => $id]);

        $groupData->employee_ids = $groupData->sales->pluck('username')->unique()->values()->all();

        // Nếu muốn giữ model object nhưng không show groupSales trong response:
        $groupData->makeHidden(['sales']);

        return $groupData;
    }
}


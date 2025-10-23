<?php

namespace App\Repositories\Campaign;

use App\Models\Campaign\Campaign;
use App\Repositories\BaseRepository;
use App\Repositories\Traits\Filterable;

class CampaignRepository extends BaseRepository
{
    use Filterable;

    protected $filterFields = [
        'is_active' => 'is_active',
        'source_type' => 'source_type',
        'type' => 'type',
        'created_at' => [self::CONDITION_FILTER_FIELD_ISSET, 'DATE', 'created_at'],
        'updated_at' => [self::CONDITION_FILTER_FIELD_ISSET, 'DATE', 'updated_at'],
    ];

    public function model()
    {
        return Campaign::class;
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

<?php

namespace App\Repositories\Campaign;

use App\Models\Campaign\CampaignAttribute;
use App\Repositories\BaseRepository;
use App\Repositories\Traits\Filterable;

class CampaignAttributeRepository extends BaseRepository
{
    use Filterable;

    protected $filterFields = [
        'type' => 'type',
    ];

    public function model()
    {
        return CampaignAttribute::class;
    }
}

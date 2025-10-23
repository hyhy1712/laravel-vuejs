<?php

namespace App\Repositories\System;

use App\Models\System\Permission;
use App\Repositories\BaseRepository;
use App\Repositories\Traits\Filterable;

class PermissionRepository extends BaseRepository
{
    use Filterable;

    public function model()
    {
        return Permission::class;
    }
}

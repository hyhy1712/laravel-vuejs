<?php

namespace App\Services\System;

use App\Models\System\Permission;
use App\Repositories\System\PermissionRepository;

class PermissionService
{
    private $permissionRepository;

    public function __construct(PermissionRepository $permissionRepository)
    {
        $this->permissionRepository = $permissionRepository;
    }

    public function list()
    {
        return $this->permissionRepository
            ->where('is_active', Permission::IS_ACTIVE)
            ->get(['display_name AS title', 'id AS key', 'module', 'group'])
            ->groupBy(['module', 'group']);
    }

    public function groupByModuleGroups()
    {
        return $this->permissionRepository
            ->get(['module', 'group'])
            ->groupBy('module')
            ->map(function ($items) {
                return $items->pluck('group')->unique()->values();
            });
    }
}

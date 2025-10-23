<?php

namespace App\Http\Controllers;

use App\Http\Controllers\MasterData\MasterDataController;
use App\Http\Requests\Groups\CreateRequest;
use App\Services\Group\GroupService;

class GroupController extends MasterDataController
{
    protected array $optionColumns = ['id', 'name', 'parent_id'];

    public function __construct(public GroupService $groupService)
    {
        parent::__construct();
    }

    protected function getService(): object
    {
        return $this->groupService;
    }

    public function store(CreateRequest $request)
    {
        return parent::create($request);
    }

    public function update(CreateRequest $request, $id)
    {
        return parent::edit($request,$id);
    }
}

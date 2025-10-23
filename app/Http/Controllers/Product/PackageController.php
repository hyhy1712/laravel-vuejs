<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\MasterData\MasterDataController;
use App\Http\Requests\Products\PackageRequest;
use App\Services\Product\PackageService;

class PackageController extends MasterDataController
{
    protected array $optionColumns = ['id', 'name', 'price'];

    public function __construct(public PackageService $packageService)
    {
        parent::__construct();
    }

    protected function getService(): object
    {
        return $this->packageService;
    }

    public function store(PackageRequest $request)
    {
        return parent::create($request);
    }

    public function update(PackageRequest $request, $id)
    {
        return parent::edit($request,$id);
    }
}

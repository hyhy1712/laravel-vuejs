<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\MasterData\MasterDataController;
use App\Http\Requests\Products\ProductGroupCreateRequest;
use App\Http\Requests\Products\ProductGroupUpdateRequest;
use App\Services\Product\ProductGroupService;

class ProductGroupController extends MasterDataController
{
    public function __construct(public ProductGroupService $productGroupService)
    {
        parent::__construct();
    }
    protected function getService(): object
    {
        return $this->productGroupService;
    }
    public function store(ProductGroupCreateRequest $request)
    {
        return parent::create($request);
    }
    public function update(ProductGroupUpdateRequest $request, $id)
    {
        return parent::edit($request,$id);
    }
}

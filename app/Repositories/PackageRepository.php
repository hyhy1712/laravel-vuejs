<?php

namespace App\Repositories;

use App\Models\Product\Package;

class PackageRepository extends BaseRepository
{
    public function model()
    {
        return Package::class;
    }
}

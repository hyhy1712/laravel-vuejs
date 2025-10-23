<?php

namespace App\Observers;

use App\Models\BaseModel;
use App\Models\Contracts\HasUserstamps;
use Illuminate\Support\Facades\Auth;

class BaseModelObserver
{
    public function creating(BaseModel $baseModel): void
    {
        if (Auth::check() && $this->isHasUserstamps($baseModel)) {
            $baseModel->created_by = Auth::id();
            $baseModel->updated_by = Auth::id();
        }
    }

    public function updating(BaseModel $baseModel): void
    {
        if (Auth::check() && $this->isHasUserstamps($baseModel)) {
            $baseModel->updated_by = Auth::id();
        }
    }

    protected function isHasUserstamps($model): bool
    {
        return $model instanceof HasUserstamps;
    }


}

<?php

namespace App\Repositories\Order;

use App\Models\Order\ActiveCode;
use App\Repositories\BaseRepository;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ActiveCodeRepository extends BaseRepository
{
    public function model()
    {
        return ActiveCode::class;
    }
}

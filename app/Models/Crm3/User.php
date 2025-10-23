<?php

namespace App\Models\Crm3;

use App\Models\BaseModel;

class User extends BaseModel
{
    protected $connection = 'mysql_crm3';

    protected $table = 'b_user';

    public function departments()
    {
        return $this->hasMany(UserInDepartment::class, 'USER_ID', 'ID');
    }
}

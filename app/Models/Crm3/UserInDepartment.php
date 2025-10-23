<?php

namespace App\Models\Crm3;

use App\Models\BaseModel;

class UserInDepartment extends BaseModel
{
    protected $connection = 'mysql_crm3';

    protected $table = 'v_user_in_departments';
}

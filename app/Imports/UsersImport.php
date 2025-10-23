<?php

namespace App\Imports;

use App\Models\System\User;

class UsersImport extends BaseImportModel
{
    public function handleModel(array $row)
    {
        return new User([
            'username' => $row['username'],
            'status' => 1,
            'password' => bcrypt($row['password']),
        ]);
    }

}

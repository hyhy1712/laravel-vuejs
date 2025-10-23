<?php

namespace App\Services\System;

use App\Exports\UsersExport;
use App\Helpers\ExcelHelper;
use App\Imports\UsersImport;
use App\Models\System\User;
use App\Repositories\System\UserRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class UserService
{
    const SERVICE_NAME = 'users';

    private $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function all($columns = ['*'])
    {
        return $this->userRepository->all($columns);
    }

    public function list(array $params = [], $columns = ['*'], $relationShip = [], $orderBy = ['id' => 'desc'], $paginate = true)
    {
        return $this->userRepository->list($params, $columns, $relationShip, $orderBy, $paginate);
    }

    public function getUserSale(array $params = [])
    {
        return $this->userRepository->whereHas('roles', function ($query) {
            $query->where('roles.name', "user-sale");
        })->list($params, false);
    }

    public function create(array $params)
    {
        try {
            DB::beginTransaction();

            $this->prepareParams($params);

            /** @var User $user */
            $user = $this->userRepository->create([
                'name' => $params['name'],
                'username' => $params['username'],
                'password' => $params['password'],
                'status' => $params['status'],
                'gtc_extension' => $params['gtc_extension'] ?? null,
                'call_center' => $params['call_center'] ?? null,
                'email' => $params['email'] ?? null,
            ]);
            $this->syncUserRoleAndDepartment($user, $params['role'] ?? [], $params['department']);

            DB::commit();
            return true;
        } catch (\Throwable $exception) {
            Log::error($exception);
        }
        DB::rollBack();
        return false;
    }

    public function detail($id)
    {
        return $this->userRepository->with(['roles', 'groups'])->findWhereFirst(['id' => $id]);
    }

    public function update($id, array $params)
    {
        try {
            DB::beginTransaction();

            $this->prepareParams($params);

            /** @var User $user */
            $user = $this->userRepository->update($params, $id);

            $this->syncUserRoleAndDepartment($user, $params['role'] ?? [], $params['department']);

            DB::commit();

            return true;
        } catch (\Throwable $exception) {
            Log::error($exception);
        }
        DB::rollBack();
        return false;
    }

    public function export($params)
    {
        return ExcelHelper::exportQueue(UsersExport::class, $params['filter'], self::SERVICE_NAME, $params['file_extension']);
    }

    public function import($file)
    {
        $fileName = $file->getClientOriginalName();
        $filePath = $file->store('imports');
        return ExcelHelper::importQueue(UsersImport::class, $fileName, $filePath);
    }

    private function prepareParams(&$params){
        if (!empty($params['password'])) {
            $params['password'] = Hash::make($params['password']);
        }
    }

    private function syncUserRoleAndDepartment(User $user, $roleIds, $departmentId)
    {
        $user->groups()->sync([
            $departmentId => ['type' => User::USER_DEPARTMENT_TYPE_MEMBER]
        ]);
        $user->roles()->sync($roleIds);
    }
}

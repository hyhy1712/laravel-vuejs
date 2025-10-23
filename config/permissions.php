<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Permission Mapping Configuration
    |--------------------------------------------------------------------------
    |
    | - "type" cho biết cách kiểm tra các permission:
    |     - 'any': Chỉ cần có MỘT trong các quyền là đủ.
    |     - 'all': Phải có TẤT CẢ các quyền mới được phép truy cập.
    |
    */

    'permissions.index' => [
        'type' => 'any',
        'permissions' => ['roles.store', 'roles.update'],
    ],
    'permissions.module-groups' => [
        'type' => 'any',
        'permissions' => ['roles.store', 'roles.update'],
    ],
    'users.show' => [
        'type' => 'any',
        'permissions' => ['users.show', 'users.update']
    ],
    'roles.show' => [
        'type' => 'any',
        'permissions' => ['roles.show', 'roles.update']
    ],
    'provinces.show' => [
        'type' => 'any',
        'permissions' => ['provinces.show', 'provinces.update'],
    ],
    'districts.show' => [
        'type' => 'any',
        'permissions' => ['districts.show', 'districts.update'],
    ],
    'posms.show' => [
        'type' => 'any',
        'permissions' => ['posms.show', 'posms.update'],
    ],
    'categories.show' => [
        'type' => 'any',
        'permissions' => ['categories.show', 'categories.update'],
    ],
    'campaigns.show' => [
        'type' => 'any',
        'permissions' => ['campaigns.show', 'campaigns.update'],
    ],
    'product-groups.show' => [
        'type' => 'any',
        'permissions' => ['product-groups.show', 'product-groups.update'],
    ],
    'packages.show' => [
        'type' => 'any',
        'permissions' => ['packages.show', 'packages.update'],
    ],
    'orders.show' => [
        'type' => 'any',
        'permissions' => ['orders.show', 'orders.update']
    ],
    'orders.generate-ship-code' => [
        'type' => 'any',
        'permissions' => ['orders.show', 'orders.update']
    ],
];

?>


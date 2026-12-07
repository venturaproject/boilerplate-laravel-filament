<?php

declare(strict_types=1);

return [
    'permissions' => [
        'customers:view', 'customers:create', 'customers:update', 'customers:delete',
        'products:view', 'products:create', 'products:update', 'products:delete',
        'orders:view', 'orders:create', 'orders:update', 'orders:delete',
        'users:view', 'users:create', 'users:update', 'users:delete',
        'roles:view', 'roles:create', 'roles:update', 'roles:delete',
    ],

    'roles' => [
        'Administrador' => [
            'customers:view', 'customers:create', 'customers:update', 'customers:delete',
            'products:view', 'products:create', 'products:update', 'products:delete',
            'orders:view', 'orders:create', 'orders:update', 'orders:delete',
            'users:view', 'users:create', 'users:update', 'users:delete',
            'roles:view', 'roles:create', 'roles:update', 'roles:delete',
        ],
        'Usuario' => [],
    ],
];

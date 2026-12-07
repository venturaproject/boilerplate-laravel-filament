<?php

declare(strict_types=1);

return [

    'servidores' => [
        'corporativo' => [
            'host' => env('CORREO_HOST'),
            'port' => env('CORREO_PORT', 587),
            'usuario' => env('CORREO_USUARIO'),
            'password' => env('CORREO_PASSWORD'),
            'from' => env('CORREO_FROM'),
            'from_name' => env('CORREO_FROM_NAME', 'Sistema GDN'),
        ],
    ],

];

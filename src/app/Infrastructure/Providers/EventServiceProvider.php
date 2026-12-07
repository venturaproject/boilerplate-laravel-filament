<?php

declare(strict_types=1);

namespace App\Infrastructure\Providers;

use App\Application\User\Listener\EnviarCredencialesUsuarioListener;
use App\Domain\User\Event\UsuarioPasswordGenerada;
use App\Infrastructure\Listener\RegistrarActividadLoginLogout;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        UsuarioPasswordGenerada::class => [
            EnviarCredencialesUsuarioListener::class,
        ],
        Login::class => [
            RegistrarActividadLoginLogout::class . '@handleLogin',
        ],
        Logout::class => [
            RegistrarActividadLoginLogout::class . '@handleLogout',
        ],
    ];
}

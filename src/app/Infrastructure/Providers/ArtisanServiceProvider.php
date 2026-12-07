<?php

declare(strict_types=1);

namespace App\Infrastructure\Providers;

use App\Infrastructure\Console\Commands\Shared\NotificarUsuariosConsole;
use App\Infrastructure\Console\Commands\User\CreateUserConsole;
use App\Infrastructure\Console\Commands\User\DeleteUserConsole;
use App\Infrastructure\Console\Commands\User\UpdateUserPasswordConsole;
use Illuminate\Support\ServiceProvider;

class ArtisanServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->commands([
            CreateUserConsole::class,
            DeleteUserConsole::class,
            UpdateUserPasswordConsole::class,
            NotificarUsuariosConsole::class,
        ]);
    }

    public function boot(): void {}
}

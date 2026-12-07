<?php

declare(strict_types=1);

namespace App\Infrastructure\Listener;

use App\Application\User\Service\UserActivityLoggerService;
use App\Domain\User\Enum\TipoAccionUsuario;
use App\Infrastructure\Persistence\Eloquent\Model\User;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;

final class RegistrarActividadLoginLogout
{
    public function __construct(private readonly UserActivityLoggerService $logger) {}

    public function handleLogin(Login $event): void
    {
        $this->register($event->user, TipoAccionUsuario::Login, 'Inicio de sesión');
    }

    public function handleLogout(Logout $event): void
    {
        $this->register($event->user, TipoAccionUsuario::Logout, 'Cierre de sesión');
    }

    private function register(mixed $user, TipoAccionUsuario $action, string $description): void
    {
        if (! $user instanceof User) {
            return;
        }

        /** @var int $userId */
        $userId = $user->getKey();

        $this->logger->log($action, $description, $userId);
    }
}

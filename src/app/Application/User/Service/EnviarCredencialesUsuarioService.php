<?php

declare(strict_types=1);

namespace App\Application\User\Service;

use App\Domain\User\Entity\User;

final class EnviarCredencialesUsuarioService
{
    public function __construct(
        private readonly UserCredentialsNotifierInterface $notifier,
    ) {}

    public function enviar(User $usuario, string $password): void
    {
        $this->notifier->notify($usuario, $password);
    }
}

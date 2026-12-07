<?php

declare(strict_types=1);

namespace App\Application\User\Listener;

use App\Application\User\Service\EnviarCredencialesUsuarioService;
use App\Domain\User\Event\UsuarioPasswordGenerada;

final class EnviarCredencialesUsuarioListener
{
    public function __construct(
        private readonly EnviarCredencialesUsuarioService $emailService,
    ) {}

    public function handle(UsuarioPasswordGenerada $event): void
    {
        $this->emailService->enviar(
            $event->user,
            $event->passwordPlano,
        );
    }
}

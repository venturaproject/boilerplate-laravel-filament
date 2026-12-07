<?php

declare(strict_types=1);

namespace App\Domain\User\Event;

use App\Domain\User\Entity\User;

final class UsuarioPasswordGenerada
{
    public readonly User $user;

    public readonly string $passwordPlano;

    public function __construct(User $user, string $passwordPlano)
    {
        $this->user = $user;
        $this->passwordPlano = $passwordPlano;
    }
}

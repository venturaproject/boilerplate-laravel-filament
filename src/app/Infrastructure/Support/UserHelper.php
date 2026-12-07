<?php

declare(strict_types=1);

namespace App\Infrastructure\Support;

use App\Infrastructure\Persistence\Eloquent\Model\User;
use RuntimeException;

class UserHelper
{
    /**
     * Devuelve el usuario autenticado tipado.
     *
     * @throws RuntimeException si no hay usuario válido
     */
    public static function get(): User
    {
        $user = auth()->user();

        if (! $user instanceof User) {
            throw new RuntimeException('Usuario autenticado no válido.');
        }

        return $user;
    }
}

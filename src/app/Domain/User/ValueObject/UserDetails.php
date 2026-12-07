<?php

declare(strict_types=1);

namespace App\Domain\User\ValueObject;

use InvalidArgumentException;

final class UserDetails
{
    public static function validateName(string $name): void
    {
        if (mb_trim($name) === '' || mb_strlen($name) > 255) {
            throw new InvalidArgumentException('El nombre es obligatorio y no puede superar 255 caracteres.');
        }
    }

    public static function validate(string $name, string $username, string $email): void
    {
        self::validateName($name);
        if (! preg_match('/^[a-z0-9.]+$/D', $username) || mb_strlen($username) > 255) {
            throw new InvalidArgumentException('El nombre de usuario solo admite minúsculas, números y puntos.');
        }
        if (! filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 255) {
            throw new InvalidArgumentException('El email no es válido.');
        }
    }
}

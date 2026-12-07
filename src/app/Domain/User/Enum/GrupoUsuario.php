<?php

declare(strict_types=1);

namespace App\Domain\User\Enum;

enum GrupoUsuario: string
{
    case Administrador = 'Administrador';
    case Usuario = 'Usuario';

    public function label(): string
    {
        return match ($this) {
            self::Administrador => 'Administrador',
            self::Usuario => 'Usuario estándar',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Administrador => 'gray',
            self::Usuario => 'secondary',
        };
    }

    public function getIcon(): string
    {
        return match ($this) {
            self::Administrador => 'heroicon-o-shield-check',
            self::Usuario => 'heroicon-o-user',
        };
    }
}

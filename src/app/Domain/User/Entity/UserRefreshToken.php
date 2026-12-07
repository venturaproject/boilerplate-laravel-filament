<?php

declare(strict_types=1);

namespace App\Domain\User\Entity;

use Carbon\Carbon;

/**
 * Propiedades públicas mutables: el flujo de refresco de tokens construye la
 * entidad vacía y va asignando campos antes de persistirla vía el repositorio.
 */
final class UserRefreshToken
{
    public ?int $id = null;

    public int $user_id = 0;

    public string $token = '';

    public Carbon $expires_at;

    public ?Carbon $used_at = null;

    public ?Carbon $created_at = null;

    public ?Carbon $updated_at = null;

    /**
     * Marca el token como usado (revocado por reuso). No persiste por sí solo:
     * quien llame a este método debe guardar la entidad con el repositorio.
     */
    public function markAsUsed(): void
    {
        $this->used_at = now();
    }

    /**
     * Verifica si el token ya fue usado.
     */
    public function isUsed(): bool
    {
        return $this->used_at !== null;
    }
}

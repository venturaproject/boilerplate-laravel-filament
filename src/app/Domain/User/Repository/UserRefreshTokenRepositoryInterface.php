<?php

declare(strict_types=1);

namespace App\Domain\User\Repository;

use App\Domain\User\Entity\UserRefreshToken;

interface UserRefreshTokenRepositoryInterface
{
    public function findByToken(string $token): ?UserRefreshToken;

    public function findByUserId(int $userId): ?UserRefreshToken;

    public function save(UserRefreshToken $refreshToken): void;

    public function delete(UserRefreshToken $refreshToken): void;

    public function deleteExpired(): void;

    public function deleteByUserId(int $userId): void;

    /**
     * Revoca todos los tokens de un usuario (por seguridad ante reuso).
     */
    public function revokeAllByUserId(int $userId): void;
}

<?php

declare(strict_types=1);

namespace App\Domain\User\Repository;

use App\Domain\User\Entity\User;

/**
 * @phpstan-type UserIdList list<int>
 * @phpstan-type UserNameList list<string>
 * @phpstan-type UserData array<string, mixed>
 */
interface UserRepositoryInterface
{
    /**
     * @param  UserIdList  $ids
     * @return UserNameList
     */
    public function getNombresPorIds(array $ids): array;

    /**
     * @param  UserData  $data
     */
    public function create(array $data): User;

    /**
     * @param  UserData  $data
     */
    public function update(User $user, array $data): User;

    public function delete(User $user): bool;

    public function findById(int $id): ?User;

    public function findByEmail(string $email): ?User;

    public function findByLogin(string $login): ?User;

    /**
     * @param  list<string>  $roles
     */
    public function syncRoles(int $userId, array $roles): void;

    /**
     * @return array<string, string>
     */
    public function availableRoles(): array;

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getAllUsers(): array;

    /**
     * @return list<string>
     */
    public function getFormattedPermissions(User $user): array;
}

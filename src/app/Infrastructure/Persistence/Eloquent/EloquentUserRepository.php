<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Eloquent;

use App\Domain\User\Entity\User;
use App\Domain\User\Repository\UserRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\Model\User as UserModel;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class EloquentUserRepository implements UserRepositoryInterface
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): User
    {
        return $this->toDomain(UserModel::create($data));
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(User $user, array $data): User
    {
        $model = UserModel::findOrFail($user->id);
        $model->update($data);

        return $this->toDomain($model);
    }

    public function delete(User $user): bool
    {
        return (bool) UserModel::findOrFail($user->id)->delete();
    }

    public function findById(int $id): ?User
    {
        $model = UserModel::find($id);

        return $model ? $this->toDomain($model) : null;
    }

    public function findByEmail(string $email): ?User
    {
        $model = UserModel::where('email', $email)->first();

        return $model ? $this->toDomain($model) : null;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getAllUsers(): array
    {
        /** @var array<int, array<string, mixed>> $users */
        $users = UserModel::all()->toArray();

        return $users;
    }

    /**
     * @return list<string>
     */
    public function getFormattedPermissions(User $user): array
    {
        return array_values(
            UserModel::findOrFail($user->id)->getAllPermissions()
                ->pluck('name')
                ->map(function (mixed $name): string {
                    assert(is_string($name));

                    return Str::ucfirst($name);
                })
                ->sort()
                ->all(),
        );
    }

    /**
     * @param  list<int>  $ids
     * @return list<string>
     */
    public function getNombresPorIds(array $ids): array
    {
        /** @var list<string> $names */
        $names = UserModel::whereIn('id', $ids)->pluck('name')->all();

        return array_values($names);
    }

    public function findByLogin(string $login): ?User
    {
        $model = UserModel::where('email', $login)->orWhere('name', $login)->orWhere('username', $login)->first();

        return $model ? $this->toDomain($model) : null;
    }

    /**
     * @param  list<string>  $roles
     */
    public function syncRoles(int $userId, array $roles): void
    {
        UserModel::findOrFail($userId)->syncRoles($roles);
    }

    /**
     * @return array<string, string>
     */
    public function availableRoles(): array
    {
        /** @var array<string, string> $roles */
        $roles = Role::where('guard_name', 'web')->orderBy('name')->pluck('name', 'name')->all();

        return $roles;
    }

    private function toDomain(UserModel $model): User
    {
        return new User($model->id, $model->name, $model->username, $model->email, $model->password, $model->avatar_url);
    }
}

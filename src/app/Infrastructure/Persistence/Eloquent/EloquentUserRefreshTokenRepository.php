<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Eloquent;

use App\Domain\User\Entity\UserRefreshToken as UserRefreshTokenEntity;
use App\Domain\User\Repository\UserRefreshTokenRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\Model\UserRefreshToken as UserRefreshTokenModel;

class EloquentUserRefreshTokenRepository implements UserRefreshTokenRepositoryInterface
{
    public function save(UserRefreshTokenEntity $refreshToken): void
    {
        $attributes = [
            'user_id' => $refreshToken->user_id,
            'token' => $refreshToken->token,
            'expires_at' => $refreshToken->expires_at,
            'used_at' => $refreshToken->used_at,
        ];

        if ($refreshToken->id === null) {
            $model = UserRefreshTokenModel::create($attributes);
            $refreshToken->id = $model->id;
            $refreshToken->created_at = $model->created_at;
            $refreshToken->updated_at = $model->updated_at;

            return;
        }

        $model = UserRefreshTokenModel::findOrFail($refreshToken->id);
        $model->fill($attributes);
        $model->save();
        $refreshToken->updated_at = $model->updated_at;
    }

    public function delete(UserRefreshTokenEntity $refreshToken): void
    {
        if ($refreshToken->id === null) {
            return;
        }

        UserRefreshTokenModel::destroy($refreshToken->id);
    }

    public function findByToken(string $token): ?UserRefreshTokenEntity
    {
        $model = UserRefreshTokenModel::where('token', $token)->first();

        return $model === null ? null : $this->toDomain($model);
    }

    public function findByUserId(int $userId): ?UserRefreshTokenEntity
    {
        $model = UserRefreshTokenModel::where('user_id', $userId)->first();

        return $model === null ? null : $this->toDomain($model);
    }

    public function deleteExpired(): void
    {
        UserRefreshTokenModel::where('expires_at', '<', now())->delete();
    }

    public function deleteByUserId(int $userId): void
    {
        UserRefreshTokenModel::where('user_id', $userId)->delete();
    }

    public function revokeAllByUserId(int $userId): void
    {
        UserRefreshTokenModel::where('user_id', $userId)
            ->update(['used_at' => now()]);
    }

    private function toDomain(UserRefreshTokenModel $model): UserRefreshTokenEntity
    {
        $entity = new UserRefreshTokenEntity();
        $entity->id = $model->id;
        $entity->user_id = $model->user_id;
        $entity->token = $model->token;
        $entity->expires_at = $model->expires_at;
        $entity->used_at = $model->used_at;
        $entity->created_at = $model->created_at;
        $entity->updated_at = $model->updated_at;

        return $entity;
    }
}

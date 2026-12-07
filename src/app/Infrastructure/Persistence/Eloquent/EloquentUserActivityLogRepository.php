<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Eloquent;

use App\Domain\User\Entity\UserActivityLog as UserActivityLogEntity;
use App\Domain\User\Repository\UserActivityLogRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\Model\UserActivityLog as UserActivityLogModel;

class EloquentUserActivityLogRepository implements UserActivityLogRepositoryInterface
{
    /**
     * Guarda un nuevo registro de actividad.
     */
    public function save(UserActivityLogEntity $log): void
    {
        UserActivityLogModel::create([
            'user_id' => $log->userId,
            'accion' => $log->accion,
            'descripcion' => $log->descripcion,
            'ip' => $log->ip,
            'user_agent' => $log->userAgent,
            'ruta' => $log->ruta,
        ]);
    }

    /**
     * Obtiene los registros más recientes de un usuario.
     *
     * @return iterable<UserActivityLogEntity>
     */
    public function getRecentForUser(int $userId, int $limit = 10): iterable
    {
        return UserActivityLogModel::query()
            ->where('user_id', $userId)
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get()
            ->map($this->toDomain(...));
    }

    private function toDomain(UserActivityLogModel $model): UserActivityLogEntity
    {
        return new UserActivityLogEntity(
            id: $model->id,
            userId: $model->user_id,
            accion: $model->accion,
            descripcion: $model->descripcion,
            ip: $model->ip,
            userAgent: $model->user_agent,
            ruta: $model->ruta,
            createdAt: $model->created_at,
        );
    }
}

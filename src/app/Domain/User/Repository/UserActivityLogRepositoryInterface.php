<?php

declare(strict_types=1);

namespace App\Domain\User\Repository;

use App\Domain\User\Entity\UserActivityLog;

interface UserActivityLogRepositoryInterface
{
    /**
     * Guarda un nuevo registro de actividad de usuario.
     */
    public function save(UserActivityLog $log): void;

    /**
     * Obtiene registros recientes para un usuario.
     *
     * @return iterable<UserActivityLog>
     */
    public function getRecentForUser(int $userId, int $limit = 10): iterable;
}

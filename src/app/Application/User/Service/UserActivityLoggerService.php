<?php

declare(strict_types=1);

namespace App\Application\User\Service;

use App\Domain\User\Entity\UserActivityLog;
use App\Domain\User\Enum\TipoAccionUsuario;
use App\Domain\User\Repository\UserActivityLogRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class UserActivityLoggerService
{
    public function __construct(
        private readonly UserActivityLogRepositoryInterface $repository,
    ) {}

    public function log(
        TipoAccionUsuario $accion,
        ?string $descripcion = null,
        ?int $usuarioId = null,
    ): void {
        $resolvedUserId = $usuarioId ?? Auth::id();

        // Evitar guardar el log si el user_id no es válido
        if (! is_int($resolvedUserId) || $resolvedUserId <= 0) {
            return;
        }

        $log = new UserActivityLog(
            id: null,
            userId: $resolvedUserId,
            accion: $accion->value,
            descripcion: $descripcion,
            ip: Request::ip(),
            userAgent: Request::header('User-Agent'),
            ruta: Request::path(),
        );

        $this->repository->save($log);
    }
}

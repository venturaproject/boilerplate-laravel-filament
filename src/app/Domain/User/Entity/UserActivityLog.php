<?php

declare(strict_types=1);

namespace App\Domain\User\Entity;

use Carbon\Carbon;

final class UserActivityLog
{
    public function __construct(
        public readonly ?int $id,
        public readonly int $userId,
        public readonly string $accion,
        public readonly ?string $descripcion,
        public readonly ?string $ip,
        public readonly ?string $userAgent,
        public readonly ?string $ruta,
        public readonly ?Carbon $createdAt = null,
    ) {}
}

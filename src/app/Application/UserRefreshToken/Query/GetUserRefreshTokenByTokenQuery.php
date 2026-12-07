<?php

declare(strict_types=1);

namespace App\Application\UserRefreshToken\Query;

final readonly class GetUserRefreshTokenByTokenQuery
{
    public function __construct(
        public string $token,
    ) {}
}

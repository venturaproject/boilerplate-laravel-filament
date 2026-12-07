<?php

declare(strict_types=1);

namespace App\Application\UserRefreshToken\Command;

final readonly class UserRefreshTokenCommand
{
    public function __construct(
        public string $refreshToken,
    ) {}
}

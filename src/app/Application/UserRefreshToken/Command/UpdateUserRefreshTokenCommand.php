<?php

declare(strict_types=1);

namespace App\Application\UserRefreshToken\Command;

final readonly class UpdateUserRefreshTokenCommand
{
    public function __construct(
        public int $userId,
        public string $newRefreshToken,
    ) {}
}

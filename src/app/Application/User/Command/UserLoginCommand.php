<?php

declare(strict_types=1);

namespace App\Application\User\Command;

final readonly class UserLoginCommand
{
    public function __construct(
        public string $login,
        public string $password,
    ) {}
}

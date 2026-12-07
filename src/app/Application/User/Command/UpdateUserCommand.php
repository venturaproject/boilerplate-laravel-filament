<?php

declare(strict_types=1);

namespace App\Application\User\Command;

final readonly class UpdateUserCommand implements \App\Application\Shared\Bus\TransactionalCommand
{
    public function __construct(
        public int $userId,
        public string $name,
        public string $username,
        public string $email,
        public ?string $password = null,
        public ?string $role = null,
        public bool $notifyCredentials = false,
    ) {}
}

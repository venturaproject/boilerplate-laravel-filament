<?php

declare(strict_types=1);

namespace App\Application\User\Command;

final readonly class CreateUserCommand implements \App\Application\Shared\Bus\TransactionalCommand
{
    public function __construct(
        public string $name,
        public string $username,
        public string $email,
        public string $password,
        public ?string $role = null,
        public bool $notifyCredentials = false,
    ) {}
}

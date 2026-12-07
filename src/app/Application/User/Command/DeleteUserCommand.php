<?php

declare(strict_types=1);

namespace App\Application\User\Command;

final readonly class DeleteUserCommand implements \App\Application\Shared\Bus\TransactionalCommand
{
    public function __construct(
        public ?int $userId = null,
        public ?string $email = null,
    ) {}
}

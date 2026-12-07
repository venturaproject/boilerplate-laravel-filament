<?php

declare(strict_types=1);

namespace App\Application\User\Command;

use App\Application\Shared\Bus\TransactionalCommand;

/** Self-service intentionally cannot carry credentials or roles. */
final readonly class UpdateOwnProfileCommand implements TransactionalCommand
{
    public function __construct(public int $userId, public string $name, public ?string $avatarUrl) {}
}

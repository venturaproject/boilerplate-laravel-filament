<?php

declare(strict_types=1);

namespace App\Application\User\UseCase;

use App\Domain\User\Repository\UserRepositoryInterface;

final class GetAvailableRoles
{
    public function __construct(private readonly UserRepositoryInterface $users) {}

    /**
     * @return array<string, string> // name => name
     */
    public function __invoke(): array
    {
        return $this->users->availableRoles();
    }
}

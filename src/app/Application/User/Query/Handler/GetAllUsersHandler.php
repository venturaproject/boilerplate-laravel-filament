<?php

declare(strict_types=1);

namespace App\Application\User\Query\Handler;

use App\Application\User\Query\GetAllUsersQuery;
use App\Domain\User\Repository\UserRepositoryInterface;

class GetAllUsersHandler
{
    private UserRepositoryInterface $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function handle(GetAllUsersQuery $query): array
    {
        return $this->userRepository->getAllUsers();
    }
}

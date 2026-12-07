<?php

declare(strict_types=1);

namespace App\Application\User\Query\Handler;

use App\Application\User\Query\GetUserByIdQuery;
use App\Domain\User\Entity\User;
use App\Domain\User\Repository\UserRepositoryInterface;

class GetUserByIdHandler
{
    private UserRepositoryInterface $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function handle(GetUserByIdQuery $query): ?User
    {
        return $this->userRepository->findById($query->userId);
    }
}

<?php

declare(strict_types=1);

namespace App\Application\User\Query\Handler;

use App\Application\User\Query\GetUserByEmailQuery;
use App\Domain\User\Entity\User;
use App\Domain\User\Repository\UserRepositoryInterface;

class GetUserByEmailHandler
{
    private UserRepositoryInterface $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function handle(GetUserByEmailQuery $query): ?User
    {
        // Buscar y devolver el usuario por su email
        return $this->userRepository->findByEmail($query->email);
    }
}

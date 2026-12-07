<?php

declare(strict_types=1);

namespace App\Application\User\UseCase;

use App\Domain\User\Entity\User;
use App\Domain\User\Repository\UserRepositoryInterface;

final class GetUsuarioPorId
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
    ) {}

    /**
     * Obtiene un usuario por su ID.
     */
    public function __invoke(int $id): ?User
    {
        return $this->userRepository->findById($id);
    }
}

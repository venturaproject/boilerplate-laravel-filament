<?php

declare(strict_types=1);

namespace App\Application\User\UseCase;

use App\Domain\User\Repository\UserRepositoryInterface;

/**
 * @phpstan-type UserIdList list<int>
 * @phpstan-type UserNameList list<string>
 */
class GetNombresDeUsuariosPorIds
{
    private UserRepositoryInterface $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    /**
     * @param  UserIdList  $ids
     * @return UserNameList
     */
    public function __invoke(array $ids): array
    {
        return $this->userRepository->getNombresPorIds($ids);
    }
}

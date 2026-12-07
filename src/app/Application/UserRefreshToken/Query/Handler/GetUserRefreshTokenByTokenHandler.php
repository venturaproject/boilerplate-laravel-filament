<?php

declare(strict_types=1);

namespace App\Application\UserRefreshToken\Query\Handler;

use App\Application\UserRefreshToken\Query\GetUserRefreshTokenByTokenQuery;
use App\Domain\User\Entity\UserRefreshToken;
use App\Domain\User\Repository\UserRefreshTokenRepositoryInterface;

class GetUserRefreshTokenByTokenHandler
{
    private UserRefreshTokenRepositoryInterface $repository;

    public function __construct(UserRefreshTokenRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function handle(GetUserRefreshTokenByTokenQuery $query): ?UserRefreshToken
    {
        return $this->repository->findByToken($query->token);
    }
}

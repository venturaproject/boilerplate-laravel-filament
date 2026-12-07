<?php

declare(strict_types=1);

namespace App\Application\UserRefreshToken\Command\Handler;

use App\Application\UserRefreshToken\Command\UpdateUserRefreshTokenCommand;
use App\Domain\User\Repository\UserRefreshTokenRepositoryInterface;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class UpdateUserRefreshTokenHandler
{
    public function __construct(
        private readonly UserRefreshTokenRepositoryInterface $repository,
    ) {}

    /**
     * @return array{refresh_token: string, expires_at: \Carbon\Carbon}
     */
    public function handle(UpdateUserRefreshTokenCommand $command): array
    {
        // Buscar el refresh token en la base de datos para el usuario específico
        $storedToken = $this->repository->findByUserId($command->userId);

        if (! $storedToken) {
            throw new BadRequestHttpException('El refresh token no existe para este usuario.');
        }

        // Actualizar el refresh token
        $storedToken->token = $command->newRefreshToken;
        $storedToken->expires_at = Carbon::now()->addDays(7);
        $this->repository->save($storedToken);

        return [
            'refresh_token' => $command->newRefreshToken,
            'expires_at' => $storedToken->expires_at,
        ];
    }
}

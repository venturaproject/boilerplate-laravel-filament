<?php

declare(strict_types=1);

namespace App\Application\UserRefreshToken\Command\Handler;

use App\Application\User\Service\AccessTokenIssuerInterface;
use App\Application\UserRefreshToken\Command\UserRefreshTokenCommand;
use App\Domain\User\Entity\UserRefreshToken;
use App\Domain\User\Repository\UserRefreshTokenRepositoryInterface;
use App\Domain\User\Repository\UserRepositoryInterface;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class UserRefreshTokenHandler
{
    private UserRefreshTokenRepositoryInterface $tokenRepository;

    private UserRepositoryInterface $userRepository;

    public function __construct(
        UserRefreshTokenRepositoryInterface $tokenRepository,
        UserRepositoryInterface $userRepository,
        private readonly AccessTokenIssuerInterface $accessTokenIssuer,
    ) {
        $this->tokenRepository = $tokenRepository;
        $this->userRepository = $userRepository;
    }

    /**
     * @return array{token: string, refresh_token: string, user: array{id: int, name: string, email: string}}
     */
    public function handle(UserRefreshTokenCommand $command): array
    {
        $refreshToken = $command->refreshToken;

        /** @var UserRefreshToken|null $storedToken */
        $storedToken = $this->tokenRepository->findByToken($refreshToken);

        if (! $storedToken) {
            throw new BadRequestHttpException('El token no es válido.');
        }

        if ($storedToken->isUsed()) {
            // Posible ataque de reuso: revocar todos los tokens del usuario
            $this->tokenRepository->revokeAllByUserId($storedToken->user_id);
            throw new BadRequestHttpException('Token de refresco usado previamente. Por seguridad, todos tus tokens han sido revocados. Por favor, inicia sesión nuevamente.');
        }

        if ($storedToken->expires_at < now()) {
            throw new BadRequestHttpException('El token ha expirado.');
        }

        $user = $this->userRepository->findById($storedToken->user_id);

        if (! $user) {
            throw new BadRequestHttpException('El usuario asociado al token no existe.');
        }

        // Marcar el token como usado ANTES de generar los nuevos
        $storedToken->markAsUsed();
        $this->tokenRepository->save($storedToken);

        $newAccessToken = $this->accessTokenIssuer->issueForUserId($user->id);
        $newRefreshToken = $this->generateRefreshToken();

        // Guardar el nuevo refresh token
        $newTokenEntity = new UserRefreshToken();
        $newTokenEntity->user_id = $user->id;
        $newTokenEntity->token = $newRefreshToken;
        /** @var int $expiryDays */
        $expiryDays = config('token.refresh_token_expiry_days', 7);
        $newTokenEntity->expires_at = Carbon::now()->addDays($expiryDays);
        $this->tokenRepository->save($newTokenEntity);

        return [
            'token' => $newAccessToken,
            'refresh_token' => $newRefreshToken,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
        ];
    }

    private function generateRefreshToken(): string
    {
        /** @var int $tokenLength */
        $tokenLength = config('token.refresh_token_length', 64);
        assert($tokenLength >= 1);

        return bin2hex(random_bytes($tokenLength));
    }
}

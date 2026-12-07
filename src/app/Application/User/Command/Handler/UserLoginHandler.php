<?php

declare(strict_types=1);

namespace App\Application\User\Command\Handler;

use App\Application\User\Command\UserLoginCommand;
use App\Application\User\Service\AccessTokenIssuerInterface;
use App\Domain\User\Entity\UserRefreshToken;
use App\Domain\User\Repository\UserRefreshTokenRepositoryInterface;
use App\Domain\User\Repository\UserRepositoryInterface;
use App\Domain\User\ValueObject\LoginResult;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

class UserLoginHandler
{
    public function __construct(
        private readonly AccessTokenIssuerInterface $accessTokenIssuer,
        private readonly UserRepositoryInterface $users,
        private readonly UserRefreshTokenRepositoryInterface $refreshTokenRepository,
    ) {}

    /**
     * Handle the user login process.
     */
    public function handle(UserLoginCommand $command): LoginResult
    {
        $user = $this->users->findByLogin($command->login);

        if (! $user || ! Hash::check($command->password, $user->password)) {
            return LoginResult::failure('Las credenciales son incorrectas.');
        }

        $token = $this->accessTokenIssuer->issueForUserId($user->id);

        // Crear el refresh token
        $refreshToken = new UserRefreshToken();
        $refreshToken->user_id = $user->id;
        $refreshToken->token = $this->generateRefreshToken();
        /** @var int $expiryDays */
        $expiryDays = config('token.refresh_token_expiry_days');
        $refreshToken->expires_at = Carbon::now()->addDays($expiryDays);
        $this->refreshTokenRepository->save($refreshToken);

        return LoginResult::success([
            'token' => $token,
            'refresh_token' => $refreshToken->token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'username' => $user->username,
                'email' => $user->email,
            ],
        ]);
    }

    /**
     * Generate a new refresh token.
     */
    private function generateRefreshToken(): string
    {
        /** @var int $tokenLength */
        $tokenLength = config('token.refresh_token_length');
        assert($tokenLength >= 1);

        return bin2hex(random_bytes($tokenLength));
    }
}

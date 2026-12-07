<?php

declare(strict_types=1);

// src/ApiResource/UserRefreshToken.php

namespace App\Infrastructure\ApiResource;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Post;
use App\Application\UserRefreshToken\Dto\UserRefreshTokenDto;
use App\Application\UserRefreshToken\State\UserRefreshTokenProcessor;
use Symfony\Component\Validator\Constraints as Assert;

#[ApiResource(
    shortName: 'Renovación de Token',
    operations: [
        new Post(
            uriTemplate: '/auth/refresh',
            processor: UserRefreshTokenProcessor::class,
            name: 'refresh_token',
            input: UserRefreshTokenDto::class,
            middleware: ['auth:api'],
        ),
    ],
    formats: ['json'],
)]
class UserRefreshToken
{
    /**
     * @Assert\NotBlank(message="El refresh token es requerido.")
     *
     * @Assert\Type("string")
     */
    public string $refreshToken;
}

<?php

declare(strict_types=1);

namespace App\Infrastructure\ApiResource;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Post;
use App\Application\User\State\UserLoginProcessor;

#[ApiResource(
    shortName: 'Autenticación de Usuario',
    operations: [
        new Post(
            uriTemplate: '/auth',
            processor: UserLoginProcessor::class,
            name: 'user_auth',
        ),
    ],
    formats: ['json'],
)]
class UserLogin
{
    public string $login;

    public string $password;
}

<?php

declare(strict_types=1);

namespace App\Application\UserRefreshToken\Dto;

use Symfony\Component\Serializer\Attribute\SerializedName;
use Symfony\Component\Validator\Constraints as Assert;

class UserRefreshTokenDto
{
    #[SerializedName('refreshToken')]
    #[Assert\NotBlank(message: 'El refresh token es requerido.')]
    #[Assert\Type('string')]
    public ?string $refreshToken = null;
}

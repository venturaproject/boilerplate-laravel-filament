<?php

declare(strict_types=1);

namespace App\Application\User\Command\Handler;

use App\Application\User\Command\UpdateOwnProfileCommand;
use App\Domain\User\Entity\User;
use App\Domain\User\Repository\UserRepositoryInterface;
use App\Domain\User\ValueObject\UserDetails;
use InvalidArgumentException;

final class UpdateOwnProfileHandler
{
    public function __construct(private readonly UserRepositoryInterface $users) {}

    public function handle(UpdateOwnProfileCommand $command): User
    {
        UserDetails::validateName($command->name);
        $user = $this->users->findById($command->userId) ?? throw new InvalidArgumentException('Usuario no encontrado.');

        return $this->users->update($user, ['name' => $command->name, 'avatar_url' => $command->avatarUrl]);
    }
}

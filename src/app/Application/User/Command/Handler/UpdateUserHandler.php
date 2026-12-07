<?php

declare(strict_types=1);

namespace App\Application\User\Command\Handler;

use App\Application\User\Command\UpdateUserCommand;
use App\Application\User\UseCase\AplicarCambiosUsuario;
use App\Domain\User\Entity\User;
use App\Domain\User\Repository\UserRepositoryInterface;
use App\Domain\User\ValueObject\UserDetails;
use Exception;
use Illuminate\Support\Facades\Hash;

class UpdateUserHandler
{
    private UserRepositoryInterface $userRepository;

    public function __construct(UserRepositoryInterface $userRepository, private readonly AplicarCambiosUsuario $applyChanges)
    {
        $this->userRepository = $userRepository;
    }

    public function handle(UpdateUserCommand $command): User
    {
        $user = $this->userRepository->findById($command->userId);

        if (! $user) {
            throw new Exception('User not found');
        }

        $userData = [
            'name' => $command->name,
            'username' => $command->username,
            'email' => $command->email,
        ];

        UserDetails::validate($command->name, $command->username, $command->email);
        if ($command->password !== null && $command->password !== '') {
            $userData['password'] = Hash::make($command->password);
        }

        $updated = $this->userRepository->update($user, $userData);

        $changes = [];
        if ($command->role !== null) {
            $changes['roles'] = $command->role;
        }
        if ($command->password !== null && $command->password !== '') {
            $changes['passwordPlano'] = $command->password;
        }

        ($this->applyChanges)($updated, $changes, isset($userData['password']) && $command->notifyCredentials);

        return $updated;
    }
}

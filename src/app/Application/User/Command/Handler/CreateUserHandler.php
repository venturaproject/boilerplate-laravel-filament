<?php

declare(strict_types=1);

namespace App\Application\User\Command\Handler;

use App\Application\User\Command\CreateUserCommand;
use App\Application\User\UseCase\AplicarCambiosUsuario;
use App\Domain\User\Entity\User;
use App\Domain\User\Repository\UserRepositoryInterface;
use App\Domain\User\ValueObject\UserDetails;
use Illuminate\Contracts\Hashing\Hasher;
use InvalidArgumentException;

class CreateUserHandler
{
    private UserRepositoryInterface $userRepository;

    private Hasher $hash;

    public function __construct(UserRepositoryInterface $userRepository, Hasher $hash, private readonly AplicarCambiosUsuario $applyChanges)
    {
        $this->userRepository = $userRepository;
        $this->hash = $hash;
    }

    /**
     * Crea un nuevo usuario en el sistema.
     */
    public function handle(CreateUserCommand $command): User
    {

        UserDetails::validate($command->name, $command->username, $command->email);
        if ($command->password === '') {
            throw new InvalidArgumentException('La contraseña es obligatoria.');
        }
        $hashedPassword = $this->hash->make($command->password);
        $userData = [
            'name' => $command->name,
            'username' => $command->username,
            'email' => $command->email,
            'password' => $hashedPassword,
        ];

        $user = $this->userRepository->create($userData);

        $changes = ['passwordPlano' => $command->password];
        if ($command->role !== null) {
            $changes['roles'] = $command->role;
        }

        ($this->applyChanges)($user, $changes, $command->notifyCredentials);

        return $user;
    }
}

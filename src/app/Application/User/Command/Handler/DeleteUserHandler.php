<?php

declare(strict_types=1);

namespace App\Application\User\Command\Handler;

use App\Application\User\Command\DeleteUserCommand;
use App\Domain\User\Repository\UserRepositoryInterface;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class DeleteUserHandler
{
    private UserRepositoryInterface $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function handle(DeleteUserCommand $command): bool
    {

        if ($command->userId) {
            $user = $this->userRepository->findById($command->userId);
        } elseif ($command->email) {
            $user = $this->userRepository->findByEmail($command->email);
        } else {
            throw new BadRequestHttpException('Se debe proporcionar un ID o un email.');
        }

        if (! $user) {
            throw new BadRequestHttpException('Usuario no encontrado.');
        }

        // Eliminar el usuario
        return $this->userRepository->delete($user);
    }
}

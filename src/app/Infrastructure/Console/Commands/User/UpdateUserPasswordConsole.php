<?php

declare(strict_types=1);

namespace App\Infrastructure\Console\Commands\User;

use App\Application\Shared\Bus\CommandBusInterface;
use App\Application\User\Command\UpdateUserCommand;
use App\Domain\User\Repository\UserRepositoryInterface;
use Illuminate\Console\Command;

class UpdateUserPasswordConsole extends Command
{
    protected $signature = 'app:update-password {id} {password}';

    protected $description = 'Actualiza la contraseña de un usuario dado su ID';

    public function __construct(
        private readonly CommandBusInterface $commandBus,
        private readonly UserRepositoryInterface $userRepository,
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $userId = (int) $this->argument('id');
        $password = $this->argument('password');

        $user = $this->userRepository->findById($userId);

        if (! $user) {
            $this->error("Usuario con ID {$userId} no encontrado.");

            return self::FAILURE;
        }

        $command = new UpdateUserCommand(
            userId: $user->id,
            name: $user->name,
            username: $user->username,
            email: $user->email,
            password: $password,
        );

        $this->commandBus->dispatch($command);

        $this->info("Contraseña actualizada correctamente para el usuario {$user->name} (ID {$user->id}).");

        return self::SUCCESS;
    }
}

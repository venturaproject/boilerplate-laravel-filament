<?php

declare(strict_types=1);

namespace App\Infrastructure\Console\Commands\User;

use App\Application\Shared\Bus\CommandBusInterface;
use App\Application\User\Command\DeleteUserCommand;
use Illuminate\Console\Command;

class DeleteUserConsole extends Command
{
    protected $signature = 'app:delete-user {id?} {email?}';

    protected $description = 'Elimina un usuario por ID o email';

    private CommandBusInterface $commandBus;

    public function __construct(CommandBusInterface $commandBus)
    {
        parent::__construct();
        $this->commandBus = $commandBus;
    }

    public function handle(): int
    {
        $id = $this->argument('id');
        $email = $this->argument('email');

        if (! $id && ! $email) {
            $this->error('Debe proporcionar al menos un ID o un email.');

            return self::FAILURE;
        }

        $userId = $id !== null ? (int) $id : null; // ⚡ Convertir explícitamente a int

        $command = new DeleteUserCommand($userId, $email);

        $result = $this->commandBus->dispatch($command);

        if ($result) {
            $this->info('Usuario eliminado exitosamente.');

            return self::SUCCESS;
        }

        $this->error('No se pudo eliminar el usuario.');

        return self::FAILURE;
    }
}

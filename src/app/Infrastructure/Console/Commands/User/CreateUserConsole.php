<?php

declare(strict_types=1);

namespace App\Infrastructure\Console\Commands\User;

use App\Application\Shared\Bus\CommandBusInterface;
use App\Application\User\Command\CreateUserCommand;
use App\Application\User\UseCase\GenerarPasswordSegura;
use Illuminate\Console\Command;
use Spatie\Permission\Models\Role;

class CreateUserConsole extends Command
{
    protected $signature = 'app:create-user
                            {name}
                            {username}
                            {email}
                            {role}';

    protected $description = 'Crea un nuevo usuario con contraseña generada y le asigna un rol';

    public function __construct(
        private readonly CommandBusInterface $commandBus,
        private readonly GenerarPasswordSegura $generarPassword,
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $name = $this->argument('name');
        $username = $this->argument('username');
        $email = $this->argument('email');
        $role = $this->argument('role');

        if (! Role::where('name', $role)->exists()) {
            $this->error("El rol '{$role}' no existe.");

            return self::FAILURE;
        }

        $passwordDto = ($this->generarPassword)();

        $command = new CreateUserCommand($name, $username, $email, $passwordDto->plana, role: $role, notifyCredentials: true);

        /** @var \App\Domain\User\Entity\User $user */
        $user = $this->commandBus->dispatch($command);

        $this->info("Usuario '{$user->name}' creado exitosamente con ID: {$user->id} y rol '{$role}'");

        $this->table(
            ['Campo', 'Valor'],
            [
                ['ID', $user->id],
                ['Nombre', $user->name],
                ['Usuario', $user->username],
                ['Email', $user->email],
                ['Rol', $role],
                ['Contraseña Generada', $passwordDto->plana],
            ],
        );

        return self::SUCCESS;
    }
}

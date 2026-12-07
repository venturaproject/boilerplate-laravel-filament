<?php

declare(strict_types=1);

namespace App\Infrastructure\Filament\Resources\UserResource\Pages;

use App\Application\Shared\Bus\CommandBusInterface;
use App\Application\User\Command\CreateUserCommand;
use App\Infrastructure\Filament\Resources\UserResource;
use App\Infrastructure\Persistence\Eloquent\Model\User;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Usuario creado correctamente.';
    }

    public function getMaxContentWidth(): string
    {
        return 'full';
    }

    /**
     * @param  array{name: string, username: string, email: string, passwordPlano: string, roles: string|null}  $data
     */
    protected function handleRecordCreation(array $data): Model
    {
        /** @var \App\Domain\User\Entity\User $user */
        $user = app(CommandBusInterface::class)->dispatch(new CreateUserCommand(
            name: $data['name'],
            username: $data['username'],
            email: $data['email'],
            password: $data['passwordPlano'],
            role: $data['roles'],
            notifyCredentials: true,
        ));

        return User::findOrFail($user->id);
    }
}

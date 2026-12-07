<?php

declare(strict_types=1);

namespace App\Infrastructure\Filament\Resources\UserResource\Pages;

use App\Application\Shared\Bus\CommandBusInterface;
use App\Application\User\Command\DeleteUserCommand;
use App\Application\User\Command\UpdateUserCommand;
use App\Infrastructure\Filament\Resources\UserResource;
use App\Infrastructure\Persistence\Eloquent\Model\User;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function hasUnsavedChangesAlert(): bool
    {
        return false;
    }

    public function getMaxContentWidth(): ?string
    {
        return 'full';
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('volver')
                ->label('Volver')
                ->color('gray')
                ->url(UserResource::getUrl('index'))
                ->icon('heroicon-o-arrow-left'),
            DeleteAction::make()
                ->using(fn(User $record): bool => (bool) app(CommandBusInterface::class)->dispatch(new DeleteUserCommand(userId: $record->id))),

        ];
    }

    public function getHeading(): string
    {
        return 'Editar Usuario';
    }

    public function getBreadcrumb(): string
    {
        return 'Editar Usuario';
    }

    public static function getNavigationLabel(): string
    {
        return 'Editar Usuario';
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Usuario actualizado correctamente.';
    }

    /**
     * @param  array{name: string, username: string, email: string, passwordPlano?: string|null, roles: string|null}  $data
     */
    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        /** @var int $userId */
        $userId = $record->getKey();

        app(CommandBusInterface::class)->dispatch(new UpdateUserCommand(
            userId: $userId,
            name: $data['name'],
            username: $data['username'],
            email: $data['email'],
            password: $data['passwordPlano'] ?? null,
            role: $data['roles'],
            notifyCredentials: true,
        ));

        return $record->refresh();
    }
}

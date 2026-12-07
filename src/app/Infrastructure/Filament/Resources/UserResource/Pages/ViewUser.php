<?php

declare(strict_types=1);

namespace App\Infrastructure\Filament\Resources\UserResource\Pages;

use App\Application\Shared\Bus\CommandBusInterface;
use App\Application\User\Command\DeleteUserCommand;
use App\Domain\User\Enum\GrupoUsuario;
use App\Infrastructure\Filament\Resources\UserResource;
use App\Infrastructure\Persistence\Eloquent\Model\User;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

final class ViewUser extends ViewRecord
{
    protected static string $resource = UserResource::class;

    public function getHeading(): string
    {
        return 'Detalle del Usuario';
    }

    public function getBreadcrumb(): string
    {
        return 'Ver Usuario';
    }

    public static function getNavigationLabel(): string
    {
        return 'Ver Usuario';
    }

    public function getMaxContentWidth(): string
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

    public function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Group::make([
                Section::make('Información del Usuario')
                    ->components([
                        TextEntry::make('name')->label('Nombre completo'),
                        TextEntry::make('username')->label('Nombre de usuario'),
                        TextEntry::make('email')->label('Correo electrónico'),
                    ])
                    ->columns(2),

                Section::make('Seguridad y Rol')
                    ->components([
                        TextEntry::make('roles.name')
                            ->label('Rol')
                            ->badge()
                            ->color(fn(string $state) => GrupoUsuario::tryFrom($state)?->getColor() ?? 'gray')
                            ->icon(fn(string $state) => GrupoUsuario::tryFrom($state)?->getIcon())
                            ->formatStateUsing(fn(string $state) => GrupoUsuario::tryFrom($state)?->label() ?? $state),
                    ])
                    ->columns(2),
            ])->columnSpan(['lg' => 2]),

            Group::make([
                Section::make('Registro')
                    ->components([
                        TextEntry::make('created_at')
                            ->label('Creado')
                            ->dateTime('d/m/Y H:i')
                            ->badge()
                            ->color('gray'),

                        TextEntry::make('updated_at')
                            ->label('Última modificación')
                            ->dateTime('d/m/Y H:i')
                            ->badge()
                            ->color('info'),
                    ]),
            ])->columnSpan(['lg' => 1]),
        ])->columns(3);
    }
}

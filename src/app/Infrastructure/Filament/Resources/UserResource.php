<?php

declare(strict_types=1);

namespace App\Infrastructure\Filament\Resources;

use App\Application\Shared\Bus\CommandBusInterface;
use App\Application\User\Command\DeleteUserCommand;
use App\Application\User\UseCase\GenerarPasswordSegura;
use App\Application\User\UseCase\GetAvailableRoles;
use App\Domain\User\Enum\GrupoUsuario;
use App\Infrastructure\Filament\Resources\UserResource\Pages\CreateUser;
use App\Infrastructure\Filament\Resources\UserResource\Pages\EditUser;
use App\Infrastructure\Filament\Resources\UserResource\Pages\ListUsers;
use App\Infrastructure\Filament\Resources\UserResource\Pages\ManageUserActivityLogs;
use App\Infrastructure\Filament\Resources\UserResource\Pages\ViewUser;
use App\Infrastructure\Persistence\Eloquent\Model\User;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Enums\SubNavigationPosition;
use Filament\Pages\Page;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;
use UnitEnum;

final class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-users';

    protected static string|UnitEnum|null $navigationGroup = 'Administración';

    protected static ?string $navigationLabel = 'Usuarios';

    protected static ?string $label = 'Usuario';

    protected static ?string $pluralLabel = 'Usuarios';

    protected static ?int $navigationSort = 99;

    protected static ?SubNavigationPosition $subNavigationPosition = SubNavigationPosition::Top;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Información del Usuario')
                ->schema([
                    TextInput::make('name')->label('Nombre completo')->required()->maxLength(255),
                    TextInput::make('username')
                        ->label('Nombre de usuario')->autocomplete('off')->required()->maxLength(255)
                        ->unique(ignoreRecord: true)->rules(['regex:/^[a-z0-9.]+$/'])->live(onBlur: true)
                        ->afterStateUpdated(
                            fn(string $state, callable $set)
                            => $set('username', mb_strtolower((string) preg_replace('/[^a-z0-9.]/', '', $state))),
                        )
                        ->validationMessages([
                            'required' => 'El nombre de usuario es obligatorio.',
                            'unique'   => 'Este nombre de usuario ya está en uso. Elige otro diferente.',
                            'regex'    => 'Solo se permiten letras minúsculas, números y puntos.',
                        ]),
                    TextInput::make('email')
                        ->label('Correo electrónico')->autocomplete('off')->email()->required()
                        ->unique(ignoreRecord: true)
                        ->validationMessages([
                            'required' => 'El correo electrónico es obligatorio.',
                            'email'    => 'Debes ingresar una dirección de correo válida.',
                            'unique'   => 'Este correo ya está registrado. Usa uno diferente.',
                        ]),
                ])
                ->columns(2),

            Section::make('Seguridad y Rol')
                ->schema([
                    TextInput::make('passwordPlano')
                        ->label('Contraseña')->disabled()->password()->dehydrated()
                        ->hintIcon('heroicon-o-question-mark-circle', tooltip: 'Por seguridad no se muestra la contraseña. Puedes generar una nueva desde el icono.')
                        ->suffixAction(
                            Action::make('generar')->icon('heroicon-m-key')->label('Generar')->color('gray')
                                ->action(function ($state, callable $set): void {
                                    $dto = app(GenerarPasswordSegura::class)();
                                    $set('passwordPlano', $dto->plana);
                                }),
                        )
                        ->required(fn(string $context) => $context === 'create')
                        ->validationMessages(['required' => 'La contraseña es obligatoria para crear un usuario.']),
                    Select::make('roles')
                        ->label('Rol')->options(app(GetAvailableRoles::class)())
                        ->searchable()->preload()->required()->native(false)
                        ->default(fn(?User $record) => $record?->getRoleNames()->first())
                        ->afterStateHydrated(
                            fn(Select $component, $state, ?User $record)
                            => $record && $record->exists ? $component->state($record->getRoleNames()->first()) : null,
                        )
                        ->dehydrateStateUsing(fn($state) => $state)
                        ->validationMessages(['required' => 'Debes seleccionar un rol para el usuario.']),
                ])
                ->columns(2),

        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('ID')->sortable()->searchable(),
                TextColumn::make('name')->label('Nombre')->sortable()->searchable(),
                TextColumn::make('username')->label('Usuario')->sortable()->searchable(),
                TextColumn::make('email')->label('Correo')->sortable()->searchable(),
                TextColumn::make('roles.name')
                    ->label('Rol')
                    ->badge()
                    ->color(fn(string $state): string => GrupoUsuario::tryFrom($state)?->getColor() ?? 'gray')
                    ->icon(fn(string $state): ?string => GrupoUsuario::tryFrom($state)?->getIcon())
                    ->formatStateUsing(fn(string $state): string => GrupoUsuario::tryFrom($state)?->label() ?? $state),
            ])
            ->recordActions([
                ActionGroup::make([
                    EditAction::make(),
                    ViewAction::make(),
                    DeleteAction::make()
                        ->using(fn(User $record): bool => (bool) app(CommandBusInterface::class)->dispatch(new DeleteUserCommand(userId: $record->id))),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->using(function (Collection $records): void {
                            $bus = app(CommandBusInterface::class);

                            /** @var Collection<int, User> $records */
                            $records->each(fn(User $record) => $bus->dispatch(new DeleteUserCommand(userId: $record->id)));
                        }),
                    ExportBulkAction::make()
                        ->label('Exportar')
                        ->color('primary')
                        ->icon('heroicon-m-arrow-down-tray'),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'edit' => EditUser::route('/{record}/edit'),
            'view' => ViewUser::route('/{record}'),
            'activity' => ManageUserActivityLogs::route('/{record}/activity'),
        ];
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getRecordSubNavigation(Page $page): array
    {
        return $page->generateNavigationItems([
            ViewUser::class,
            EditUser::class,
            ManageUserActivityLogs::class,
        ]);
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->hasRole(GrupoUsuario::Administrador->value) ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->hasRole(GrupoUsuario::Administrador->value) ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->hasRole(GrupoUsuario::Administrador->value) ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->hasRole(GrupoUsuario::Administrador->value) ?? false;
    }
}

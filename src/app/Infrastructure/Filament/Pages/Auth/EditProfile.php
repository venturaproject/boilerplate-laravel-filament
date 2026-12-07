<?php

declare(strict_types=1);

namespace App\Infrastructure\Filament\Pages\Auth;

use App\Application\Shared\Bus\CommandBusInterface;
use App\Application\User\Command\UpdateOwnProfileCommand;
use App\Infrastructure\Filament\Support\PermissionLabeler;
use App\Infrastructure\Persistence\Eloquent\Model\User as UserModel;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Flex;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;

class EditProfile extends \Filament\Auth\Pages\EditProfile
{
    public function getHeading(): string
    {
        return 'Perfil de Usuario';
    }

    public function getSubheading(): string
    {
        return 'Administra la configuración de tu cuenta y establece tus preferencias.';
    }

    protected function getFormActions(): array
    {
        return [];
    }

    private function currentUser(): UserModel
    {
        /** @var UserModel $user */
        $user = $this->getUser();

        return $user;
    }

    private function nameFormField(): TextInput
    {
        $field = $this->getNameFormComponent();
        assert($field instanceof TextInput);

        return $field;
    }

    protected function getAvatarFormComponent(): Component
    {
        return FileUpload::make('avatar_url')
            ->label('Avatar')
            ->hiddenLabel()
            ->inlineLabel(false)
            ->avatar()
            ->disk('local')
            ->directory('avatars')
            ->visibility('private')
            ->extraAttributes(['class' => 'profile-avatar-upload']);
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make('Perfil')
                ->vertical()
                ->contained(false)
                ->columnSpanFull()
                ->extraAttributes(['class' => 'profile-tabs'])
                ->tabs([
                    Tab::make('Perfil')
                        ->icon('heroicon-o-user')
                        ->schema([
                            Section::make('Perfil')
                                ->description('Así es como te verán otras personas en el sitio.')
                                ->extraAttributes(['class' => 'profile-details-section'])
                                ->schema([
                                    Flex::make([
                                        $this->getAvatarFormComponent()->grow(false),
                                        TextEntry::make('profile_name')
                                            ->hiddenLabel()
                                            ->inlineLabel(false)
                                            ->state(fn(): string => $this->currentUser()->name)
                                            ->belowContent('Selecciona una imagen para cambiar tu foto.'),
                                    ])
                                        ->from('sm')
                                        ->extraAttributes(['class' => 'profile-avatar-row'])
                                        ->columnSpanFull(),
                                    $this->nameFormField()
                                        ->label('Nombre completo')
                                        ->inlineLabel(false)
                                        ->columnSpanFull(),
                                    Actions::make([$this->getSaveFormAction()])
                                        ->columnSpanFull(),
                                    TextEntry::make('profile_email')
                                        ->label('Email')
                                        ->inlineLabel(false)
                                        ->icon('heroicon-o-envelope')
                                        ->state(fn(): string => $this->currentUser()->email)
                                        ->extraAttributes(['class' => 'profile-info-card'])
                                        ->columnSpanFull(),
                                    TextEntry::make('profile_roles')
                                        ->label('Roles')
                                        ->inlineLabel(false)
                                        ->badge()
                                        ->color('gray')
                                        ->state(fn(): array => $this->getUser()->getRoleNames()->all())
                                        ->placeholder('Sin roles asignados')
                                        ->extraAttributes(['class' => 'profile-info-card'])
                                        ->belowContent('Tu email y contraseña son gestionados por el administrador.')
                                        ->columnSpanFull(),
                                ])
                                ->columns(2),
                        ]),

                    Tab::make('Permisos')
                        ->icon('heroicon-o-shield-check')
                        ->schema([
                            Section::make('Roles asignados')
                                ->schema([
                                    TextEntry::make('roles_display')
                                        ->hiddenLabel()
                                        ->inlineLabel(false)
                                        ->badge()
                                        ->color('primary')
                                        ->state(fn(): array => $this->getUser()->getRoleNames()->all())
                                        ->placeholder('Sin roles asignados')
                                        ->columnSpanFull(),
                                ]),
                            Section::make('Permisos asignados')
                                ->schema([
                                    TextEntry::make('permissions_display')
                                        ->hiddenLabel()
                                        ->inlineLabel(false)
                                        ->badge()
                                        ->color('gray')
                                        ->state(fn(): array => $this->getUser()->getAllPermissions()
                                            ->pluck('name')
                                            ->map(function (mixed $name): string {
                                                assert(is_string($name));

                                                return PermissionLabeler::format($name);
                                            })
                                            ->sort()
                                            ->values()
                                            ->all())
                                        ->placeholder('Sin permisos asignados')
                                        ->columnSpanFull(),
                                ]),
                        ]),
                ]),
        ]);
    }

    /**
     * @param  array{name: string, avatar_url?: string|null}  $data
     */
    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $userId = $this->getUser()->getAuthIdentifier();
        assert(is_int($userId));

        app(CommandBusInterface::class)->dispatch(new UpdateOwnProfileCommand(
            userId: $userId,
            name: $data['name'],
            avatarUrl: $data['avatar_url'] ?? null,
        ));

        return $record->refresh();
    }

    /**
     * Tras guardar, refresca el sidebar y el topbar (componentes Livewire
     * independientes de esta página) para que el nuevo avatar se vea al
     * momento, sin recargar la página.
     */
    protected function afterSave(): void
    {
        $this->dispatch('refresh-sidebar');
        $this->dispatch('refresh-topbar');
    }
}

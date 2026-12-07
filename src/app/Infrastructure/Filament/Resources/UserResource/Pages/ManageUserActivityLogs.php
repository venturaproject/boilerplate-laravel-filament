<?php

declare(strict_types=1);

namespace App\Infrastructure\Filament\Resources\UserResource\Pages;

use App\Domain\User\Enum\TipoAccionUsuario;
use App\Infrastructure\Filament\Resources\UserResource;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

final class ManageUserActivityLogs extends ManageRelatedRecords
{
    protected static string $resource = UserResource::class;

    protected static string $relationship = 'activityLogs';

    public function getTitle(): string
    {
        return 'Actividad Usuario';
    }

    public function getBreadcrumb(): string
    {
        return 'Actividad';
    }

    public static function getNavigationLabel(): string
    {
        return 'Actividad';
    }

    public function getMaxContentWidth(): string
    {
        return 'full';
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('accion')
                    ->label('Acción')
                    ->badge()
                    ->color('primary')
                    ->formatStateUsing(
                        fn(string $state): string => TipoAccionUsuario::tryFrom($state)?->label() ?? ucfirst(str_replace('_', ' ', $state)),
                    ),
                TextColumn::make('descripcion')->label('Descripción')->limit(50),
                TextColumn::make('ip')->label('IP')->searchable(),
                TextColumn::make('user_agent')->label('Navegador')->limit(30)->toggleable(),
                TextColumn::make('created_at')->label('Fecha')->dateTime('d/m/Y H:i')->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([])
            ->toolbarActions([]);
    }
}

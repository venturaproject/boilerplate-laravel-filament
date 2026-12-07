<?php

declare(strict_types=1);

namespace App\Infrastructure\Filament\Resources\UserResource\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UserActivityLogRelationManager extends RelationManager
{
    protected static string $relationship = 'activityLogs';

    protected static ?string $title = 'Actividad del Usuario';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('accion')->label('Acción'),
                TextColumn::make('descripcion')->label('Descripción')->wrap(),
                TextColumn::make('ip')->label('IP'),
                TextColumn::make('ruta')->label('Ruta'),
                TextColumn::make('created_at')->label('Fecha')->dateTime('d/m/Y H:i'),
            ])
            ->defaultSort('created_at', 'desc');
    }
}

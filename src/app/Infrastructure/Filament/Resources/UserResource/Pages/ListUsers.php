<?php

declare(strict_types=1);

namespace App\Infrastructure\Filament\Resources\UserResource\Pages;

use App\Infrastructure\Filament\Resources\UserResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    public function getMaxContentWidth(): string
    {
        return 'full';
    }

    public function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Crear Usuario')
                ->icon('heroicon-m-plus'),
        ];
    }
}

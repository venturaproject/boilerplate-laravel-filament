<?php

declare(strict_types=1);

namespace App\Infrastructure\Filament\Resources\ProductResource\Pages;

use App\Infrastructure\Filament\Resources\ProductResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProducts extends ListRecords
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->icon('heroicon-m-plus'),
        ];
    }

    public function getMaxContentWidth(): string
    {
        return 'full';
    }
}

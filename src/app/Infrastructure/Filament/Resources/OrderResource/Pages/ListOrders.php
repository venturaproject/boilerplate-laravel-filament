<?php

declare(strict_types=1);

namespace App\Infrastructure\Filament\Resources\OrderResource\Pages;

use App\Infrastructure\Filament\Resources\OrderResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListOrders extends ListRecords
{
    protected static string $resource = OrderResource::class;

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

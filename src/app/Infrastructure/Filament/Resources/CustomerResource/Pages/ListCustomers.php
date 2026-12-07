<?php

declare(strict_types=1);

namespace App\Infrastructure\Filament\Resources\CustomerResource\Pages;

use App\Infrastructure\Filament\Resources\CustomerResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCustomers extends ListRecords
{
    protected static string $resource = CustomerResource::class;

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

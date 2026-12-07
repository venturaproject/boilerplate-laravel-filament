<?php

declare(strict_types=1);

namespace App\Infrastructure\Filament\Resources\CustomerResource\Pages;

use App\Infrastructure\Filament\Resources\CustomerResource;
use Filament\Actions\EditAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ViewCustomer extends ViewRecord
{
    protected static string $resource = CustomerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Section::make('Datos del cliente')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('name')->label('Nombre'),
                        TextEntry::make('email')->label('Email'),
                        TextEntry::make('created_at')->label('Fecha de alta')->dateTime(),
                    ]),
                Section::make('Dirección de envío')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('address_street')->label('Calle')->placeholder('—'),
                        TextEntry::make('address_city')->label('Ciudad')->placeholder('—'),
                        TextEntry::make('address_postal_code')->label('Código postal')->placeholder('—'),
                        TextEntry::make('address_country')->label('País')->placeholder('—'),
                    ]),
            ]);
    }

    public function getMaxContentWidth(): string
    {
        return 'full';
    }
}

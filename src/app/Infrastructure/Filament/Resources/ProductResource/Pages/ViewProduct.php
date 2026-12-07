<?php

declare(strict_types=1);

namespace App\Infrastructure\Filament\Resources\ProductResource\Pages;

use App\Infrastructure\Filament\Resources\ProductResource;
use App\Infrastructure\Persistence\Eloquent\Model\ProductModel;
use Filament\Actions\EditAction;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ViewProduct extends ViewRecord
{
    protected static string $resource = ProductResource::class;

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
                Section::make('Datos del producto')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('sku')->label('SKU'),
                        TextEntry::make('name')->label('Nombre'),
                        TextEntry::make('description')->label('Descripción')->columnSpanFull()->placeholder('—'),
                        TextEntry::make('price_amount_minor_units')
                            ->label('Precio')
                            ->formatStateUsing(fn(ProductModel $record): string => number_format($record->price_amount_minor_units / 100, 2) . ' ' . $record->price_currency),
                        TextEntry::make('stock_quantity')->label('Stock')->badge(),
                        ImageEntry::make('image_filename')->label('Imagen')->disk('public')->columnSpanFull(),
                        TextEntry::make('created_at')->label('Fecha de alta')->dateTime(),
                    ]),
            ]);
    }

    public function getMaxContentWidth(): string
    {
        return 'full';
    }
}

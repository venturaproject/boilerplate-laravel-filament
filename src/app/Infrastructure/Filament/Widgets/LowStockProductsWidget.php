<?php

declare(strict_types=1);

namespace App\Infrastructure\Filament\Widgets;

use App\Infrastructure\Persistence\Eloquent\Model\ProductModel;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LowStockProductsWidget extends TableWidget
{
    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Productos con stock bajo')
            ->query(
                ProductModel::query()
                    ->where('stock_quantity', '<=', 5)
                    ->orderBy('stock_quantity')
                    ->limit(10),
            )
            ->columns([
                TextColumn::make('sku')->label('SKU'),
                TextColumn::make('name')->label('Nombre'),
                TextColumn::make('stock_quantity')
                    ->label('Stock')
                    ->badge()
                    ->color(fn(int $state): string => $state <= 0 ? 'danger' : 'warning'),
            ])
            ->paginated(false)
            ->defaultSort('stock_quantity');
    }
}

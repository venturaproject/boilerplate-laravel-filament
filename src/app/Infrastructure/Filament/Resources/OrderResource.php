<?php

declare(strict_types=1);

namespace App\Infrastructure\Filament\Resources;

use App\Domain\Order\ValueObject\OrderStatus;
use App\Infrastructure\Filament\Resources\OrderResource\Pages\CreateOrder;
use App\Infrastructure\Filament\Resources\OrderResource\Pages\ListOrders;
use App\Infrastructure\Filament\Resources\OrderResource\Pages\ViewOrder;
use App\Infrastructure\Filament\Resources\OrderResource\RelationManagers\LinesRelationManager;
use App\Infrastructure\Persistence\Eloquent\Model\OrderModel;
use BackedEnum;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\ViewAction;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;
use UnitEnum;

final class OrderResource extends Resource
{
    protected static ?string $model = OrderModel::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-shopping-cart';

    protected static string|UnitEnum|null $navigationGroup = 'Ventas';

    protected static ?string $navigationLabel = 'Pedidos';

    protected static ?string $label = 'Pedido';

    protected static ?string $pluralLabel = 'Pedidos';

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('ID')->sortable(),
                TextColumn::make('customer.name')->label('Cliente')->searchable()->sortable(),
                TextColumn::make('status')
                    ->label('Estado')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        OrderStatus::Placed->value => 'success',
                        OrderStatus::Cancelled->value => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        OrderStatus::Draft->value => 'Borrador',
                        OrderStatus::Placed->value => 'Confirmado',
                        OrderStatus::Cancelled->value => 'Cancelado',
                        default => $state,
                    })
                    ->sortable(),
                TextColumn::make('total_amount_minor_units')
                    ->label('Total')
                    ->formatStateUsing(fn(OrderModel $record): string => $record->total_amount_minor_units !== null
                        ? number_format($record->total_amount_minor_units / 100, 2) . ' ' . $record->total_currency
                        : '—')
                    ->sortable(),
                TextColumn::make('lines_count')->label('Líneas')->counts('lines'),
                TextColumn::make('created_at')->label('Fecha')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Estado')
                    ->options([
                        OrderStatus::Draft->value => 'Borrador',
                        OrderStatus::Placed->value => 'Confirmado',
                        OrderStatus::Cancelled->value => 'Cancelado',
                    ]),
            ])
            ->recordActions([
                ActionGroup::make([
                    ViewAction::make(),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    ExportBulkAction::make()
                        ->label('Exportar')
                        ->color('primary')
                        ->icon('heroicon-m-arrow-down-tray'),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            LinesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOrders::route('/'),
            'create' => CreateOrder::route('/create'),
            'view' => ViewOrder::route('/{record}'),
        ];
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->can('orders:view') ?? false;
    }

    public static function canView(Model $record): bool
    {
        return auth()->user()?->can('orders:view') ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can('orders:create') ?? false;
    }
}

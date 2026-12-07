<?php

declare(strict_types=1);

namespace App\Infrastructure\Filament\Resources;

use App\Application\Product\Command\AdjustStockCommand;
use App\Application\Product\Command\DeleteProductCommand;
use App\Application\Shared\Bus\CommandBusInterface;
use App\Domain\Shared\ValueObject\Currency;
use App\Infrastructure\Filament\Resources\ProductResource\Pages\CreateProduct;
use App\Infrastructure\Filament\Resources\ProductResource\Pages\EditProduct;
use App\Infrastructure\Filament\Resources\ProductResource\Pages\ListProducts;
use App\Infrastructure\Filament\Resources\ProductResource\Pages\ViewProduct;
use App\Infrastructure\Persistence\Eloquent\Model\ProductModel;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;
use UnitEnum;

final class ProductResource extends Resource
{
    protected static ?string $model = ProductModel::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-cube';

    protected static string|UnitEnum|null $navigationGroup = 'Ventas';

    protected static ?string $navigationLabel = 'Productos';

    protected static ?string $label = 'Producto';

    protected static ?string $pluralLabel = 'Productos';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Datos del producto')
                ->columns(2)
                ->schema([
                    TextInput::make('sku')
                        ->label('SKU')
                        ->required()
                        ->maxLength(255)
                        ->helperText('Formato XXX-XXXX, p. ej. ABC-1234')
                        ->disabledOn('edit'),
                    TextInput::make('name')
                        ->label('Nombre')
                        ->required()
                        ->maxLength(255),
                    Textarea::make('description')
                        ->label('Descripción')
                        ->columnSpanFull(),
                    TextInput::make('price_amount')
                        ->label('Precio')
                        ->numeric()
                        ->required()
                        ->prefix('€')
                        ->helperText('En unidad completa, p. ej. 19.99')
                        ->afterStateHydrated(function (TextInput $component, $state, ?ProductModel $record): void {
                            if ($record !== null) {
                                $component->state(round($record->price_amount_minor_units / 100, 2));
                            }
                        }),
                    Select::make('price_currency')
                        ->label('Moneda')
                        ->options([
                            Currency::EUR->value => Currency::EUR->value,
                            Currency::USD->value => Currency::USD->value,
                        ])
                        ->default(Currency::EUR->value)
                        ->required(),
                    TextInput::make('stock_quantity')
                        ->label('Stock inicial')
                        ->numeric()
                        ->integer()
                        ->minValue(0)
                        ->default(0)
                        ->required()
                        ->visibleOn('create'),
                    FileUpload::make('image_filename')
                        ->label('Imagen')
                        ->image()
                        ->directory('products')
                        ->visibility('public')
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image_filename')->label('')->disk('public'),
                TextColumn::make('sku')->label('SKU')->searchable()->sortable(),
                TextColumn::make('name')->label('Nombre')->searchable()->sortable(),
                TextColumn::make('price_amount_minor_units')
                    ->label('Precio')
                    ->formatStateUsing(fn(ProductModel $record): string => number_format($record->price_amount_minor_units / 100, 2) . ' ' . $record->price_currency)
                    ->sortable(),
                TextColumn::make('stock_quantity')
                    ->label('Stock')
                    ->badge()
                    ->color(fn(int $state): string => match (true) {
                        $state <= 0 => 'danger',
                        $state <= 5 => 'warning',
                        default => 'success',
                    })
                    ->sortable(),
                TextColumn::make('created_at')->label('Fecha de alta')->dateTime()->sortable(),
            ])
            ->recordActions([
                ActionGroup::make([
                    EditAction::make(),
                    ViewAction::make(),
                    ActionGroup::make([
                        Action::make('increase_stock')
                            ->label('Añadir stock')
                            ->icon('heroicon-o-plus-circle')
                            ->schema([
                                TextInput::make('quantity')->label('Cantidad')->numeric()->integer()->minValue(1)->required(),
                            ])
                            ->action(function (ProductModel $record, array $data): void {
                                /** @var array{quantity: int|string} $data */
                                app(CommandBusInterface::class)->dispatch(new AdjustStockCommand(
                                    id: $record->id,
                                    delta: (int) $data['quantity'],
                                    reason: 'restock',
                                ));
                            }),
                        Action::make('decrease_stock')
                            ->label('Reservar stock')
                            ->icon('heroicon-o-minus-circle')
                            ->schema([
                                TextInput::make('quantity')->label('Cantidad')->numeric()->integer()->minValue(1)->required(),
                            ])
                            ->action(function (ProductModel $record, array $data): void {
                                /** @var array{quantity: int|string} $data */
                                app(CommandBusInterface::class)->dispatch(new AdjustStockCommand(
                                    id: $record->id,
                                    delta: -(int) $data['quantity'],
                                    reason: 'manual_adjustment',
                                ));
                            }),
                    ])->label('Ajustar stock')->icon('heroicon-o-archive-box'),
                    DeleteAction::make()
                        ->using(function (ProductModel $record): bool {
                            app(CommandBusInterface::class)->dispatch(new DeleteProductCommand($record->id));

                            return true;
                        }),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->using(function (Collection $records): void {
                            $bus = app(CommandBusInterface::class);

                            /** @var Collection<int, ProductModel> $records */
                            $records->each(fn(ProductModel $record) => $bus->dispatch(new DeleteProductCommand($record->id)));
                        }),
                    ExportBulkAction::make()
                        ->label('Exportar')
                        ->color('primary')
                        ->icon('heroicon-m-arrow-down-tray'),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProducts::route('/'),
            'create' => CreateProduct::route('/create'),
            'view' => ViewProduct::route('/{record}'),
            'edit' => EditProduct::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->can('products:view') ?? false;
    }

    public static function canView(Model $record): bool
    {
        return auth()->user()?->can('products:view') ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can('products:create') ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->can('products:update') ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->can('products:delete') ?? false;
    }
}

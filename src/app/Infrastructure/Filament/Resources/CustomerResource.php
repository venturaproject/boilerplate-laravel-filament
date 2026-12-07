<?php

declare(strict_types=1);

namespace App\Infrastructure\Filament\Resources;

use App\Application\Customer\Command\DeleteCustomerCommand;
use App\Application\Shared\Bus\CommandBusInterface;
use App\Infrastructure\Filament\Resources\CustomerResource\Pages\CreateCustomer;
use App\Infrastructure\Filament\Resources\CustomerResource\Pages\EditCustomer;
use App\Infrastructure\Filament\Resources\CustomerResource\Pages\ListCustomers;
use App\Infrastructure\Filament\Resources\CustomerResource\Pages\ViewCustomer;
use App\Infrastructure\Persistence\Eloquent\Model\CustomerModel;
use BackedEnum;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;
use UnitEnum;

final class CustomerResource extends Resource
{
    protected static ?string $model = CustomerModel::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-users';

    protected static string|UnitEnum|null $navigationGroup = 'Ventas';

    protected static ?string $navigationLabel = 'Clientes';

    protected static ?string $label = 'Cliente';

    protected static ?string $pluralLabel = 'Clientes';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Datos del cliente')
                ->columns(2)
                ->schema([
                    TextInput::make('name')
                        ->label('Nombre')
                        ->required()
                        ->maxLength(255)
                        ->disabledOn('edit'),
                    TextInput::make('email')
                        ->label('Email')
                        ->email()
                        ->required()
                        ->maxLength(255)
                        ->disabledOn('edit'),
                    TextInput::make('address_street')->label('Calle')->maxLength(255),
                    TextInput::make('address_city')->label('Ciudad')->maxLength(255),
                    TextInput::make('address_postal_code')->label('Código postal')->maxLength(20),
                    TextInput::make('address_country')
                        ->label('País')
                        ->maxLength(255)
                        ->helperText('La dirección se copia como snapshot en cada pedido que se registre a partir de ahora; los pedidos ya existentes no cambian.'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('ID')->sortable(),
                TextColumn::make('name')->label('Nombre')->searchable()->sortable(),
                TextColumn::make('email')->label('Email')->searchable()->sortable(),
                IconColumn::make('address_street')
                    ->label('Con dirección')
                    ->boolean()
                    ->getStateUsing(fn(CustomerModel $record): bool => $record->address_street !== null),
                TextColumn::make('created_at')->label('Fecha de alta')->dateTime()->sortable(),
            ])
            ->filters([
                TernaryFilter::make('address_street')
                    ->label('Tiene dirección')
                    ->nullable()
                    ->queries(
                        true: fn(Builder $query) => $query->whereNotNull('address_street'),
                        false: fn(Builder $query) => $query->whereNull('address_street'),
                    ),
            ])
            ->recordActions([
                ActionGroup::make([
                    EditAction::make(),
                    ViewAction::make(),
                    DeleteAction::make()
                        ->using(function (CustomerModel $record): bool {
                            app(CommandBusInterface::class)->dispatch(new DeleteCustomerCommand($record->id));

                            return true;
                        }),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->using(function (Collection $records): void {
                            $bus = app(CommandBusInterface::class);

                            /** @var Collection<int, CustomerModel> $records */
                            $records->each(fn(CustomerModel $record) => $bus->dispatch(new DeleteCustomerCommand($record->id)));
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
            'index' => ListCustomers::route('/'),
            'create' => CreateCustomer::route('/create'),
            'view' => ViewCustomer::route('/{record}'),
            'edit' => EditCustomer::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->can('customers:view') ?? false;
    }

    public static function canView(Model $record): bool
    {
        return auth()->user()?->can('customers:view') ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can('customers:create') ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->can('customers:update') ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->can('customers:delete') ?? false;
    }
}

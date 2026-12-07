<?php

declare(strict_types=1);

namespace App\Infrastructure\Filament\Resources\CustomerResource\Pages;

use App\Application\Customer\Command\DeleteCustomerCommand;
use App\Application\Customer\Command\UpdateCustomerAddressCommand;
use App\Application\Shared\Bus\CommandBusInterface;
use App\Infrastructure\Filament\Resources\CustomerResource;
use App\Infrastructure\Persistence\Eloquent\Model\CustomerModel;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditCustomer extends EditRecord
{
    protected static string $resource = CustomerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->using(function (CustomerModel $record): bool {
                    app(CommandBusInterface::class)->dispatch(new DeleteCustomerCommand($record->id));

                    return true;
                }),
        ];
    }

    /**
     * @param  array{address_street: string, address_city: string, address_postal_code: string, address_country: string}  $data
     */
    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        /** @var int $customerId */
        $customerId = $record->getKey();

        app(CommandBusInterface::class)->dispatch(new UpdateCustomerAddressCommand(
            customerId: $customerId,
            addressStreet: $data['address_street'],
            addressCity: $data['address_city'],
            addressPostalCode: $data['address_postal_code'],
            addressCountry: $data['address_country'],
        ));

        return $record->refresh();
    }

    public function getMaxContentWidth(): ?string
    {
        return 'full';
    }
}

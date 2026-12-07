<?php

declare(strict_types=1);

namespace App\Infrastructure\Filament\Resources\CustomerResource\Pages;

use App\Application\Customer\Command\RegisterCustomerCommand;
use App\Application\Customer\DTO\CustomerResponse;
use App\Application\Shared\Bus\CommandBusInterface;
use App\Infrastructure\Filament\Resources\CustomerResource;
use App\Infrastructure\Persistence\Eloquent\Model\CustomerModel;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateCustomer extends CreateRecord
{
    protected static string $resource = CustomerResource::class;

    /**
     * @param  array{name: string, email: string, address_street: string|null, address_city: string|null, address_postal_code: string|null, address_country: string|null}  $data
     */
    protected function handleRecordCreation(array $data): Model
    {
        /** @var CustomerResponse $response */
        $response = app(CommandBusInterface::class)->dispatch(new RegisterCustomerCommand(
            name: $data['name'],
            email: $data['email'],
            addressStreet: $data['address_street'] ?: null,
            addressCity: $data['address_city'] ?: null,
            addressPostalCode: $data['address_postal_code'] ?: null,
            addressCountry: $data['address_country'] ?: null,
        ));

        return CustomerModel::findOrFail($response->id);
    }

    public function getMaxContentWidth(): string
    {
        return 'full';
    }
}

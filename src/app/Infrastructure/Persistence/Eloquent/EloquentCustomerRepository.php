<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Eloquent;

use App\Domain\Customer\Entity\Customer;
use App\Domain\Customer\Repository\CustomerRepositoryInterface;
use App\Domain\Customer\ValueObject\Address;
use App\Domain\Shared\ValueObject\Email;
use App\Infrastructure\Persistence\Eloquent\Model\CustomerModel;
use DateTimeImmutable;
use Illuminate\Database\Eloquent\Builder;

class EloquentCustomerRepository implements CustomerRepositoryInterface
{
    public function findById(int $id): ?Customer
    {
        $model = CustomerModel::find($id);

        return $model === null ? null : $this->toDomain($model);
    }

    public function findByEmail(Email $email): ?Customer
    {
        $model = CustomerModel::where('email', $email->value)->first();

        return $model === null ? null : $this->toDomain($model);
    }

    /**
     * @param  list<int>  $ids
     * @return list<Customer>
     */
    public function findByIds(array $ids): array
    {
        return array_values(CustomerModel::whereIn('id', $ids)->get()->map($this->toDomain(...))->all());
    }

    /**
     * @return array{data: list<Customer>, total: int}
     */
    public function findPaginated(int $page, int $limit, ?string $search = null, ?bool $hasAddress = null): array
    {
        $query = CustomerModel::query();
        $this->applySearch($query, $search);
        $this->applyHasAddress($query, $hasAddress);

        $total = $query->count();
        $models = $query
            ->orderByDesc('created_at')
            ->forPage($page, $limit)
            ->get();

        return [
            'data' => array_values($models->map($this->toDomain(...))->all()),
            'total' => $total,
        ];
    }

    public function countAll(): int
    {
        return CustomerModel::count();
    }

    public function countWithAddress(): int
    {
        return CustomerModel::whereNotNull('address_street')->count();
    }

    public function countWithoutAddress(): int
    {
        return CustomerModel::whereNull('address_street')->count();
    }

    /**
     * @return list<Customer>
     */
    public function findForExport(): array
    {
        return array_values(CustomerModel::orderBy('name')->get()->map($this->toDomain(...))->all());
    }

    public function save(Customer $customer): Customer
    {
        $model = $customer->getId() !== null ? CustomerModel::find($customer->getId()) : null;
        $model ??= new CustomerModel();

        $address = $customer->getAddress();
        $model->fill([
            'name' => $customer->getName(),
            'email' => $customer->getEmail()->value,
            'address_street' => $address?->street,
            'address_city' => $address?->city,
            'address_postal_code' => $address?->postalCode,
            'address_country' => $address?->country,
        ]);
        $model->save();

        if ($customer->getId() === null) {
            $customer->setId($model->id);
        }

        return $customer;
    }

    public function delete(Customer $customer): void
    {
        if ($customer->getId() === null) {
            return;
        }

        CustomerModel::destroy($customer->getId());
    }

    /**
     * @param  Builder<CustomerModel>  $query
     */
    private function applySearch(Builder $query, ?string $search): void
    {
        if ($search === null || mb_trim($search) === '') {
            return;
        }

        $query->where(function ($q) use ($search): void {
            $q->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%");
        });
    }

    /**
     * @param  Builder<CustomerModel>  $query
     */
    private function applyHasAddress(Builder $query, ?bool $hasAddress): void
    {
        if ($hasAddress === null) {
            return;
        }

        if ($hasAddress) {
            $query->whereNotNull('address_street');
        } else {
            $query->whereNull('address_street');
        }
    }

    private function toDomain(CustomerModel $model): Customer
    {
        $address = $model->address_street !== null
            ? new Address(
                (string) $model->address_street,
                (string) $model->address_city,
                (string) $model->address_postal_code,
                (string) $model->address_country,
            )
            : null;

        return Customer::reconstruct(
            id: $model->id,
            name: $model->name,
            email: new Email($model->email),
            address: $address,
            createdAt: new DateTimeImmutable($model->created_at->toDateTimeString()),
        );
    }
}

<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Eloquent;

use App\Domain\Product\Entity\Product;
use App\Domain\Product\Repository\ProductRepositoryInterface;
use App\Domain\Product\ValueObject\Sku;
use App\Domain\Shared\ValueObject\Currency;
use App\Domain\Shared\ValueObject\Money;
use App\Infrastructure\Persistence\Eloquent\Model\ProductModel;
use DateTimeImmutable;

class EloquentProductRepository implements ProductRepositoryInterface
{
    public function findById(int $id): ?Product
    {
        $model = ProductModel::query()
            ->when(\Illuminate\Support\Facades\DB::transactionLevel() > 0, fn($query) => $query->lockForUpdate())
            ->find($id);

        return $model === null ? null : $this->toDomain($model);
    }

    public function findBySku(Sku $sku): ?Product
    {
        $model = ProductModel::where('sku', $sku->value())->first();

        return $model === null ? null : $this->toDomain($model);
    }

    /**
     * @param  list<int>  $ids
     * @return list<Product>
     */
    public function findByIds(array $ids): array
    {
        return array_values(ProductModel::whereIn('id', $ids)->get()->map($this->toDomain(...))->all());
    }

    /**
     * @return array{data: list<Product>, total: int}
     */
    public function findPaginated(int $page, int $limit, ?string $search = null): array
    {
        $query = ProductModel::query();

        if ($search !== null && mb_trim($search) !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            });
        }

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
        return ProductModel::count();
    }

    public function countLowStock(int $threshold): int
    {
        return ProductModel::where('stock_quantity', '<=', $threshold)->count();
    }

    /**
     * @return list<Product>
     */
    public function findForExport(): array
    {
        return array_values(ProductModel::orderBy('name')->get()->map($this->toDomain(...))->all());
    }

    public function save(Product $product): Product
    {
        $model = $product->getId() !== null ? ProductModel::find($product->getId()) : null;
        $model ??= new ProductModel();

        $model->fill([
            'sku' => $product->getSku()->value(),
            'name' => $product->getName(),
            'description' => $product->getDescription(),
            'price_amount_minor_units' => $product->getPrice()->amountMinorUnits(),
            'price_currency' => $product->getPrice()->currency()->value,
            'stock_quantity' => $product->getStockQuantity(),
            'image_filename' => $product->getImageFilename(),
        ]);
        $model->save();

        if ($product->getId() === null) {
            $product->setId($model->id);
        }

        return $product;
    }

    public function delete(Product $product): void
    {
        if ($product->getId() === null) {
            return;
        }

        ProductModel::destroy($product->getId());
    }

    private function toDomain(ProductModel $model): Product
    {
        return Product::reconstruct(
            id: $model->id,
            sku: new Sku($model->sku),
            name: $model->name,
            description: $model->description,
            price: Money::fromMinorUnits($model->price_amount_minor_units, Currency::from($model->price_currency)),
            stockQuantity: $model->stock_quantity,
            imageFilename: $model->image_filename,
            createdAt: new DateTimeImmutable($model->created_at->toDateTimeString()),
        );
    }
}

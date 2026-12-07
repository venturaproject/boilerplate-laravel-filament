<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Eloquent\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $sku
 * @property string $name
 * @property string|null $description
 * @property int $price_amount_minor_units
 * @property string $price_currency
 * @property int $stock_quantity
 * @property string|null $image_filename
 * @property Carbon $created_at
 */
class ProductModel extends Model
{
    protected $table = 'products';

    public $timestamps = false;

    protected $fillable = [
        'sku',
        'name',
        'description',
        'price_amount_minor_units',
        'price_currency',
        'stock_quantity',
        'image_filename',
    ];

    protected $casts = [
        'price_amount_minor_units' => 'integer',
        'stock_quantity' => 'integer',
        'created_at' => 'datetime',
    ];
}

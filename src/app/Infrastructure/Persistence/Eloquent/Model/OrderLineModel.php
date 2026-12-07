<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Eloquent\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $order_id
 * @property int $product_id
 * @property string $product_sku
 * @property string $product_name
 * @property int $unit_price_amount_minor_units
 * @property string $unit_price_currency
 * @property int $quantity
 */
class OrderLineModel extends Model
{
    protected $table = 'order_lines';

    public function getLineTotalAmountMinorUnitsAttribute(): int
    {
        return \App\Infrastructure\Persistence\Eloquent\OrderLineMapper::toDomain($this)->getLineTotal()->amountMinorUnits();
    }

    public $timestamps = false;

    protected $fillable = [
        'order_id',
        'product_id',
        'product_sku',
        'product_name',
        'unit_price_amount_minor_units',
        'unit_price_currency',
        'quantity',
    ];

    protected $casts = [
        'unit_price_amount_minor_units' => 'integer',
        'quantity' => 'integer',
    ];

    /**
     * @return BelongsTo<OrderModel, $this>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(OrderModel::class, 'order_id');
    }
}

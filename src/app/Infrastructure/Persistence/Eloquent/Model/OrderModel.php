<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Eloquent\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $customer_id
 * @property string $status
 * @property string|null $shipping_address_street
 * @property string|null $shipping_address_city
 * @property string|null $shipping_address_postal_code
 * @property string|null $shipping_address_country
 * @property int|null $total_amount_minor_units
 * @property string|null $total_currency
 * @property Carbon $created_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, OrderLineModel> $lines
 */
class OrderModel extends Model
{
    protected $table = 'orders';

    public $timestamps = false;

    protected $fillable = [
        'customer_id',
        'status',
        'shipping_address_street',
        'shipping_address_city',
        'shipping_address_postal_code',
        'shipping_address_country',
        'total_amount_minor_units',
        'total_currency',
    ];

    protected $casts = [
        'total_amount_minor_units' => 'integer',
        'created_at' => 'datetime',
    ];

    /**
     * @return HasMany<OrderLineModel, $this>
     */
    public function lines(): HasMany
    {
        return $this->hasMany(OrderLineModel::class, 'order_id');
    }

    /**
     * @return BelongsTo<CustomerModel, $this>
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(CustomerModel::class, 'customer_id');
    }
}

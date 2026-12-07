<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Eloquent\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string|null $address_street
 * @property string|null $address_city
 * @property string|null $address_postal_code
 * @property string|null $address_country
 * @property Carbon $created_at
 */
class CustomerModel extends Model
{
    protected $table = 'customers';

    public $timestamps = false;

    protected $fillable = [
        'name',
        'email',
        'address_street',
        'address_city',
        'address_postal_code',
        'address_country',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];
}

<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Eloquent\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property string $accion
 * @property string|null $descripcion
 * @property string|null $ip
 * @property string|null $user_agent
 * @property string|null $ruta
 * @property Carbon $created_at
 * @property-read User $user
 */
class UserActivityLog extends Model
{
    protected $table = 'user_activity_logs';

    protected $fillable = [
        'user_id',
        'accion',
        'descripcion',
        'ip',
        'user_agent',
        'ruta',
    ];

    /** @var bool */
    public $timestamps = true;

    public const UPDATED_AT = null;

    /** @var array<string, string> */
    protected $casts = [
        'created_at' => 'datetime',
    ];

    /**
     * @phpstan-return BelongsTo<User, UserActivityLog>
     */
    public function user(): BelongsTo
    {
        /** @var BelongsTo<User, UserActivityLog> */
        return $this->belongsTo(User::class);
    }
}

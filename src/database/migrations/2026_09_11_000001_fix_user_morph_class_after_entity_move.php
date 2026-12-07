<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * El model Eloquent User se movió de App\Domain\User\Entity\User a
 * App\Infrastructure\Persistence\Eloquent\Model\User. Spatie/Laravel guardan el
 * nombre de clase como string en las columnas polimórficas (model_type,
 * tokenable_type, notifiable_type), así que las filas existentes dejaron de
 * coincidir con la clase real: los usuarios perdían sus roles/permisos y
 * cualquier notificación/token asociado.
 */
return new class extends Migration {
    private const OLD_CLASS = 'App\\Domain\\User\\Entity\\User';

    private const NEW_CLASS = 'App\\Infrastructure\\Persistence\\Eloquent\\Model\\User';

    /** @var array<string, string> */
    private array $tables = [
        'model_has_roles' => 'model_type',
        'model_has_permissions' => 'model_type',
        'personal_access_tokens' => 'tokenable_type',
        'notifications' => 'notifiable_type',
    ];

    public function up(): void
    {
        foreach ($this->tables as $table => $column) {
            if (! Schema::hasTable($table) || ! Schema::hasColumn($table, $column)) {
                continue;
            }

            DB::table($table)
                ->where($column, self::OLD_CLASS)
                ->update([$column => self::NEW_CLASS]);
        }
    }

    public function down(): void
    {
        foreach ($this->tables as $table => $column) {
            if (! Schema::hasTable($table) || ! Schema::hasColumn($table, $column)) {
                continue;
            }

            DB::table($table)
                ->where($column, self::NEW_CLASS)
                ->update([$column => self::OLD_CLASS]);
        }
    }
};

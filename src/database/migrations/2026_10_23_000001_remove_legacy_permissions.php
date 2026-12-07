<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::table('permissions')
            ->where('guard_name', 'web')
            ->whereIn('name', [
                'ver reportes',
                'customers:read', 'customers:write',
                'products:read', 'products:write',
                'orders:read', 'orders:write',
                'users:read', 'users:write',
                'roles:read', 'roles:write',
            ])
            ->delete();
    }

    public function down(): void {}
};

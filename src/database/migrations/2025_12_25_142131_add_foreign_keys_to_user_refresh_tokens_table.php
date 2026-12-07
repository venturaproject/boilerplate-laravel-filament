<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('user_refresh_tokens', function (Blueprint $table): void {
            $table->foreign(['user_id'], 'refresh_tokens_user_id_foreign')->references(['id'])->on('users')->onUpdate('restrict')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_refresh_tokens', function (Blueprint $table): void {
            $table->dropForeign('refresh_tokens_user_id_foreign');
        });
    }
};

<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers');
            $table->string('status', 20)->default('draft');
            $table->string('shipping_address_street')->nullable();
            $table->string('shipping_address_city')->nullable();
            $table->string('shipping_address_postal_code')->nullable();
            $table->string('shipping_address_country')->nullable();
            $table->unsignedInteger('total_amount_minor_units')->nullable();
            $table->string('total_currency', 3)->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

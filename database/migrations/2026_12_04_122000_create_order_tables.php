<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table): void {
            $table->id();
            $table->string('number', 32)->unique();
            $table->string('idempotency_key', 64)->unique();
            $table->string('customer_name', 160);
            $table->string('email', 190);
            $table->string('phone', 40);
            $table->string('address', 500);
            $table->char('currency', 3)->default('RUB');
            $table->unsignedBigInteger('total_minor');
            $table->string('status', 24)->default('new')->index();
            $table->timestamps();
        });

        Schema::create('order_lines', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained('catalog_products')->nullOnDelete();
            $table->string('name');
            $table->string('sku');
            $table->string('unit', 24);
            $table->unsignedBigInteger('price_minor');
            $table->unsignedInteger('quantity');
            $table->unsignedBigInteger('total_minor');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_lines');
        Schema::dropIfExists('orders');
    }
};

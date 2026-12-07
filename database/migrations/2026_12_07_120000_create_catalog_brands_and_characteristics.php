<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('catalog_brands', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 120)->unique();
            $table->string('slug', 140)->unique();
            $table->unsignedSmallInteger('position')->default(0);
            $table->timestamps();
        });

        Schema::create('catalog_characteristics', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 120)->unique();
            $table->string('slug', 140)->unique();
            $table->string('unit', 32)->nullable();
            $table->unsignedSmallInteger('position')->default(0);
            $table->timestamps();
        });

        Schema::table('catalog_products', function (Blueprint $table): void {
            $table->foreignId('brand_id')->nullable()->after('category_id')->constrained('catalog_brands')->nullOnDelete();
        });

        Schema::create('catalog_product_characteristics', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('product_id')->constrained('catalog_products')->cascadeOnDelete();
            $table->foreignId('characteristic_id')->constrained('catalog_characteristics')->restrictOnDelete();
            $table->string('value', 255);
            $table->timestamps();
            $table->unique(['product_id', 'characteristic_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catalog_product_characteristics');

        Schema::table('catalog_products', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('brand_id');
        });

        Schema::dropIfExists('catalog_characteristics');
        Schema::dropIfExists('catalog_brands');
    }
};

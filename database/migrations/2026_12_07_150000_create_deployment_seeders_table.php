<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deployment_seeders', function (Blueprint $table): void {
            $table->string('name')->primary();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deployment_seeders');
    }
};

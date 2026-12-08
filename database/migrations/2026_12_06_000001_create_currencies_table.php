<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('currencies', function (Blueprint $table) {
            $table->id();
            $table->string('code', 3)->unique();          // ISO 4217, mis. USD
            $table->string('name');                        // Dolar Amerika Serikat
            $table->string('country')->nullable();
            $table->string('flag', 16)->nullable();        // emoji bendera
            $table->unsignedInteger('unit')->default(1);   // kurs per X unit (mis. JPY per 100)
            $table->decimal('buy_rate', 15, 2)->default(0);  // harga kami beli (pelanggan jual)
            $table->decimal('sell_rate', 15, 2)->default(0); // harga kami jual (pelanggan beli)
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('icon', 16)->nullable();
            $table->string('summary', 255);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->text('value')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('services');
        Schema::dropIfExists('currencies');
    }
};

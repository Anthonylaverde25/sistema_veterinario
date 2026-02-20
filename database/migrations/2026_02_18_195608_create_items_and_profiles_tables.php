<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. ITEMS (Tabla Maestra)
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();

            // Identificadores y Clasificación
            $table->string('sku')->index(); // Código Interno
            $table->string('name');
            $table->enum('type', ['physical', 'service'])->index(); // Discriminador

            // Relaciones Clave
            $table->foreignId('unit_id')->constrained()->restrictOnDelete();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete(); // Comercial
            $table->foreignId('family_id')->nullable()->constrained()->nullOnDelete();   // Fiscal

            // Precios Base
            $table->decimal('sale_price', 15, 4)->default(0);
            $table->decimal('purchase_price', 15, 4)->default(0);

            // Estado y Atributos
            $table->boolean('is_active')->default(true);
            $table->json('attributes')->nullable(); // { color: "red", size: "L" }

            $table->timestamps();

            // Unicidad de SKU por empresa
            $table->unique(['company_id', 'sku']);
        });

        // 2. PHYSICAL PROFILES (Detalles de Productos)
        Schema::create('item_physical_profiles', function (Blueprint $table) {
            $table->foreignId('item_id')->primary()->constrained()->cascadeOnDelete();

            $table->string('barcode')->nullable()->index(); // EAN/UPC
            $table->decimal('weight', 10, 4)->nullable(); // Kg
            $table->decimal('dimension_length', 10, 1)->nullable();
            $table->decimal('dimension_width', 10, 1)->nullable();
            $table->decimal('dimension_height', 10, 1)->nullable();
            $table->enum('dimension_unit', ['mm', 'cm', 'm', 'in', 'ft'])->nullable();
            $table->boolean('is_inventoriable')->default(true);

            $table->timestamps();
        });

        // 3. SERVICE PROFILES (Detalles de Servicios)
        Schema::create('item_service_profiles', function (Blueprint $table) {
            $table->foreignId('item_id')->primary()->constrained()->cascadeOnDelete();

            $table->integer('estimated_time')->nullable(); // Minutos
            $table->boolean('req_scheduling')->default(false); // Requiere Agenda

            $table->timestamps();
        });

        // 4. ITEM TAX RATES (Pivote Muchos-a-Muchos)
        Schema::create('item_tax_rates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tax_rate_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['item_id', 'tax_rate_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_tax_rates');
        Schema::dropIfExists('item_service_profiles');
        Schema::dropIfExists('item_physical_profiles');
        Schema::dropIfExists('items');
    }
};

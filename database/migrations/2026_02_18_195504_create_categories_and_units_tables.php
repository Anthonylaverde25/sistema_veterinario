<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. UNIT TYPES (Dimensiones: Peso, Volumen, Tiempo, Unidad/Conteo)
        Schema::create('unit_types', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['company_id', 'name']);
        });

        // 2. UNITS (Escalas: Kg, Hora, Servicio)
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete(); // Multi-company
            $table->foreignId('unit_type_id')->constrained()->restrictOnDelete();
            $table->string('code')->index(); // kg, m, hr, srv
            $table->string('name'); // Kilogramo, Metro, Hora, Servicio
            $table->timestamps();

            // Unicidad por compañía (no puede haber dos 'kg' en la misma empresa)
            $table->unique(['company_id', 'code']);
        });

        // 3. CATEGORIES (Árbol Comercial)
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // Indexar parent_id para búsquedas recursivas rápidas
            $table->index('parent_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
        Schema::dropIfExists('units');
        Schema::dropIfExists('unit_types');
    }
};

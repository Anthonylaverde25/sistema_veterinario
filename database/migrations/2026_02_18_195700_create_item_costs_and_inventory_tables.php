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
        // 1. ITEM COSTS (Historial de Costos)
        Schema::create('item_costs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained()->cascadeOnDelete();

            $table->decimal('cost', 15, 4);
            $table->timestamp('effective_date'); // Fecha desde cuando aplica

            $table->timestamps();

            // Indexar para búsquedas rápidas por fecha
            $table->index(['item_id', 'effective_date']);
        });

        // 2. INVENTORY STOCK (Niveles por Almacén)
        Schema::create('inventory_stock', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained('stores')->cascadeOnDelete(); // Almacén
            $table->foreignId('item_id')->constrained('items')->cascadeOnDelete();

            $table->decimal('quantity_on_hand', 15, 4)->default(0); // Físico
            $table->decimal('quantity_reserved', 15, 4)->default(0); // Comprometido

            $table->timestamp('last_count_at')->nullable(); // Último inventario físico

            $table->timestamps();

            // Un registro por Item por Almacén
            $table->unique(['store_id', 'item_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_stock');
        Schema::dropIfExists('item_costs');
    }
};

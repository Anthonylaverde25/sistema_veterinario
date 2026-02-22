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
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained('items')->cascadeOnDelete();

            $table->foreignId('source_store_id')->nullable()->constrained('stores')->nullOnDelete();
            $table->foreignId('destination_store_id')->nullable()->constrained('stores')->nullOnDelete();

            $table->decimal('quantity', 15, 4);
            $table->enum('type', ['entry', 'exit', 'transfer']);
            $table->string('reason'); // purchase, sale, adjustment, transfer, damage, etc.

            $table->string('reference')->nullable();
            $table->foreignId('user_id')->constrained('users');

            $table->text('notes')->nullable();
            $table->timestamps();

            // Índices para optimizar reportes
            $table->index('item_id');
            $table->index('source_store_id');
            $table->index('destination_store_id');
            $table->index('type');
            $table->index('reason');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};

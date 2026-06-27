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
        Schema::create('item_serials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained('items')->cascadeOnDelete();
            $table->foreignId('batch_id')->nullable()->constrained('batches')->nullOnDelete();
            $table->string('serial_number');
            $table->foreignId('store_id')->nullable()->constrained('stores')->nullOnDelete();
            $table->enum('status', ['available', 'reserved', 'sold', 'damaged', 'maintenance', 'under_review'])->default('available');
            $table->foreignId('purchase_line_id')->nullable()->constrained('document_lines')->nullOnDelete();
            $table->foreignId('sale_line_id')->nullable()->constrained('document_lines')->nullOnDelete();
            $table->timestamps();

            // Unique constraint: A serial number must be unique for a specific item
            $table->unique(['item_id', 'serial_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_serials');
    }
};

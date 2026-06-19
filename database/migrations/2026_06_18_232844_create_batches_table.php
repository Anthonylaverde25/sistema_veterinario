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
        Schema::create('batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained('items')->cascadeOnDelete();
            $table->string('internal_batch_number', 100);
            $table->string('supplier_batch_number', 100)->nullable();
            $table->foreignId('partner_id')->nullable()->constrained('partners')->nullOnDelete();
            $table->date('manufactured_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->string('status', 50)->default('active');
            $table->json('attributes')->nullable();
            $table->timestamps();

            // Indexes and Uniqueness constraints
            $table->unique(['item_id', 'internal_batch_number']);
            $table->index('supplier_batch_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('batches');
    }
};

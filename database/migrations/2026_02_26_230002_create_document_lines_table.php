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
        Schema::create('document_lines', function (Blueprint $column) {
            $column->id();
            $column->foreignId('document_id')->constrained()->cascadeOnDelete();
            $column->foreignId('item_id')->nullable()->constrained();
            $column->unsignedInteger('position')->default(0);
            $column->string('name');
            $column->text('description')->nullable();
            $column->decimal('quantity', 18, 4);
            $column->decimal('unit_price', 18, 4);
            $column->decimal('discount_percent', 8, 4)->default(0);
            $column->decimal('discount_amount', 18, 4)->default(0);
            $column->decimal('line_subtotal', 18, 4);
            $column->decimal('tax_amount', 18, 4)->default(0);
            $column->decimal('line_total', 18, 4);
            $column->json('meta')->nullable();
            $column->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document_lines');
    }
};

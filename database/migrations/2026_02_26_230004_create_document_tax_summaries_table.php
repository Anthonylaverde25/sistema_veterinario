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
        Schema::create('document_tax_summaries', function (Blueprint $column) {
            $column->id();
            $column->foreignId('document_id')->constrained()->cascadeOnDelete();
            $column->foreignId('tax_rate_id')->nullable()->constrained();
            $column->string('name');
            $column->decimal('rate', 8, 4);
            $column->string('tax_operation'); // add, subtract
            $column->decimal('base_amount', 18, 4);
            $column->decimal('tax_amount', 18, 4);
            $column->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document_tax_summaries');
    }
};

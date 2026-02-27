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
        Schema::create('documents', function (Blueprint $column) {
            $column->id();
            $column->foreignId('company_id')->constrained()->cascadeOnDelete();
            $column->foreignId('document_type_id')->constrained();
            $column->foreignId('number_series_id')->nullable()->constrained();
            $column->string('operation')->index(); // sale, purchase
            $column->foreignId('partner_id')->nullable()->constrained();
            $column->string('status')->index()->default('draft'); // draft, issued, cancelled
            $column->date('issue_date')->nullable()->index();
            $column->date('due_date')->nullable();
            $column->smallInteger('year')->nullable();
            $column->string('series')->nullable();
            $column->unsignedBigInteger('number')->nullable();
            $column->string('number_serie')->nullable()->index(); // The complete number
            $column->string('external_reference')->nullable();
            $column->foreignId('currency_id')->constrained();
            $column->decimal('exchange_rate', 18, 8)->default(1);
            $column->decimal('subtotal', 18, 4)->default(0);
            $column->decimal('discount_total', 18, 4)->default(0);
            $column->decimal('tax_total', 18, 4)->default(0);
            $column->decimal('total', 18, 4)->default(0);
            $column->json('partner_snapshot')->nullable();
            $column->json('billing_snapshot')->nullable();
            $column->text('notes')->nullable();
            $column->json('meta')->nullable();
            $column->foreignId('created_by')->constrained('users');
            $column->foreignId('issued_by')->nullable()->constrained('users');
            $column->timestamps();
            $column->softDeletes();

            $column->unique(['company_id', 'document_type_id', 'year', 'series', 'number'], 'unique_document_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};

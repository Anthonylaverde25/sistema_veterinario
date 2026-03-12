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
        Schema::create('document_links', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_document_id')->constrained('documents')->cascadeOnDelete();
            $table->foreignId('child_document_id')->constrained('documents')->cascadeOnDelete();
            $table->string('relation_type')->default('conversion');
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->index(['parent_document_id', 'child_document_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document_links');
    }
};

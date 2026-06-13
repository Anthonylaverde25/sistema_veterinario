<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('document_cancellations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('reason_id')->constrained('cancellation_reasons')->restrictOnDelete();
            $table->foreignId('rectification_type_id')->nullable()->constrained('rectification_types')->restrictOnDelete();
            $table->foreignId('rectification_modality_id')->nullable()->constrained('rectification_modalities')->restrictOnDelete();
            $table->foreignId('cancelled_by')->nullable()->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_cancellations');
    }
};

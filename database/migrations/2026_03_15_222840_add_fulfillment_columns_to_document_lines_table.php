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
        Schema::table('document_lines', function (Blueprint $table) {
            $table->decimal('processed_quantity', 15, 4)->default(0)->after('quantity')
                ->comment('Cantidad de esta línea que ya ha sido convertida a un documento sucesor');
            
            $table->foreignId('source_line_id')->nullable()->after('processed_quantity')
                ->constrained('document_lines')
                ->nullOnDelete()
                ->comment('ID de la línea origen de la que proviene esta línea (trazabilidad)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('document_lines', function (Blueprint $table) {
            $table->dropForeign(['source_line_id']);
            $table->dropColumn(['processed_quantity', 'source_line_id']);
        });
    }
};

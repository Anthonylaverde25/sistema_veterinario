<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::table('number_series', function (Blueprint $table) {
            $table->dropForeign(['document_type_id']);
            $table->dropUnique(['document_type_id', 'serie', 'year']);
            $table->foreignId('company_id')->after('id')->constrained()->cascadeOnDelete();
            $table->unique(['company_id', 'document_type_id', 'serie', 'year']);
            $table->foreign('document_type_id')->references('id')->on('document_types')->cascadeOnDelete();
        });
    }


    public function down(): void
    {
        Schema::table('number_series', function (Blueprint $table) {
            $table->dropForeign(['document_type_id']);

            $table->dropUnique(['company_id', 'document_type_id', 'serie', 'year']);

            $table->dropForeign(['company_id']);
            $table->dropColumn('company_id');

            $table->unique(['document_type_id', 'serie', 'year']);

            $table->foreign('document_type_id')->references('id')->on('document_types')->cascadeOnDelete();
        });
    }
};

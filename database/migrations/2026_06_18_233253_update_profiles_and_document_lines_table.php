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
        Schema::table('item_physical_profiles', function (Blueprint $table) {
            $table->boolean('has_batches')->default(false)->after('is_inventoriable');
        });

        Schema::table('document_lines', function (Blueprint $table) {
            $table->foreignId('batch_id')->nullable()->after('store_id')->constrained('batches')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('document_lines', function (Blueprint $table) {
            $table->dropConstrainedForeignId('batch_id');
        });

        Schema::table('item_physical_profiles', function (Blueprint $table) {
            $table->dropColumn('has_batches');
        });
    }
};

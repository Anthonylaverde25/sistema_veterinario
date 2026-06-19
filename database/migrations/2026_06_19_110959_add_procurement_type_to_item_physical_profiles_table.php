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
            $table->enum('procurement_type', ['buy', 'make'])->default('buy')->after('is_inventoriable')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('item_physical_profiles', function (Blueprint $table) {
            $table->dropColumn('procurement_type');
        });
    }
};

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
        Schema::table('item_physical_profiles', function (Blueprint $table) {
            $table->boolean('has_stock_alert')->default(false)->after('stock_min');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('item_physical_profiles', function (Blueprint $table) {
            $table->dropColumn('has_stock_alert');
        });
    }
};

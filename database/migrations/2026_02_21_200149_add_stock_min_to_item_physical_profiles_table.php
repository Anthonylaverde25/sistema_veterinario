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
            $table->decimal('stock_min', 15, 4)->default(0)->after('is_inventoriable');
        });
    }

    public function down(): void
    {
        Schema::table('item_physical_profiles', function (Blueprint $table) {
            $table->dropColumn('stock_min');
        });
    }
};

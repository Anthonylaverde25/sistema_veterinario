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
        Schema::table('item_partner', function (Blueprint $table) {
            $table->string('provider_sku')->nullable()->after('partner_id');
            $table->string('internal_code')->nullable()->after('provider_sku'); // Nullable to prevent failure on existing rows
            $table->decimal('purchase_price', 15, 4)->nullable()->after('internal_code');
            $table->integer('lead_time_days')->unsigned()->nullable()->after('purchase_price');
            $table->decimal('min_order_quantity', 15, 4)->default(1.0000)->after('lead_time_days');
            $table->boolean('is_active')->default(true)->after('min_order_quantity');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('item_partner', function (Blueprint $table) {
            $table->dropColumn([
                'provider_sku',
                'internal_code',
                'purchase_price',
                'lead_time_days',
                'min_order_quantity',
                'is_active',
            ]);
        });
    }
};

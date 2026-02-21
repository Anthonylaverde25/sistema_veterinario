<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // 1. Create pivot table
        Schema::create('item_partner', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('partner_id')->constrained()->cascadeOnDelete();
            $table->boolean('is_default')->default(false);
            $table->timestamps();
            $table->unique(['item_id', 'partner_id']);
        });

        // 2. Migrate existing partner_id data to pivot
        $items = DB::table('items')->whereNotNull('partner_id')->get(['id', 'partner_id']);
        foreach ($items as $item) {
            DB::table('item_partner')->insert([
                'item_id' => $item->id,
                'partner_id' => $item->partner_id,
                'is_default' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 3. Drop old FK column
        Schema::table('items', function (Blueprint $table) {
            $table->dropConstrainedForeignId('partner_id');
        });
    }

    public function down(): void
    {
        // Re-add partner_id to items
        Schema::table('items', function (Blueprint $table) {
            $table->foreignId('partner_id')->nullable()->after('family_id')->constrained()->nullOnDelete();
        });

        // Migrate pivot data back
        $pivots = DB::table('item_partner')->where('is_default', true)->get();
        foreach ($pivots as $pivot) {
            DB::table('items')->where('id', $pivot->item_id)->update([
                'partner_id' => $pivot->partner_id,
            ]);
        }

        Schema::dropIfExists('item_partner');
    }
};

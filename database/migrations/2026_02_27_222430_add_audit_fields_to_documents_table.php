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
        Schema::table('documents', function (Blueprint $table) {
            $table->foreignId('updated_by')->nullable()->after('issued_by')->constrained('users');
            $table->foreignId('cancelled_by')->nullable()->after('updated_by')->constrained('users');
            $table->timestamp('cancelled_at')->nullable()->after('cancelled_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropForeign(['updated_by']);
            $table->dropForeign(['cancelled_by']);
            $table->dropColumn(['updated_by', 'cancelled_by', 'cancelled_at']);
        });
    }
};

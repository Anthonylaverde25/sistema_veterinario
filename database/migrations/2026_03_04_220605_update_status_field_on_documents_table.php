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
            $table->dropIndex(['status']); // Drop index first for SQLite compatibility in tests
            $table->dropColumn('status');
            $table->foreignId('document_status_id')->nullable()->constrained('document_statuses');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropForeign(['document_status_id']);
            $table->dropColumn('document_status_id');
            $table->string('status')->default('draft');
        });
    }
};

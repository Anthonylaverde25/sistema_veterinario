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
        Schema::create('addresses', function (Blueprint $table) {
            $table->id();

            // Dirección
            $table->string('street', 150)->nullable();        // Calle y número
            $table->string('street_2', 150)->nullable();      // Piso, depto, etc.
            $table->string('city', 100)->nullable();          // Ciudad / localidad
            $table->string('state', 100)->nullable();         // Provincia / estado
            $table->string('postal_code', 20)->nullable();    // Código postal
            $table->string('country', 100)->default('Argentina');

            // Relación polimórfica: Company, User, Client, Supplier, etc.
            $table->morphs('addressable');

            // Meta
            $table->timestamps();
            $table->softDeletes();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('addresses');
    }
};

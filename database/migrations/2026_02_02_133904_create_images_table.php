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
        Schema::create('images', function (Blueprint $table) {
            $table->id();
            $table->string('path'); // La ruta relativa o URL de la imagen en el storage
            $table->string('type')->nullable()->default('general'); // Para diferenciar 'logo', 'banner', 'avatar'
            $table->morphs('imageable'); // Crea imageable_id (bigint) e imageable_type (varchar)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('images');
    }
};

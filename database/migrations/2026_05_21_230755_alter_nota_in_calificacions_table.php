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
        Schema::table('calificacions', function (Blueprint $table) {
            // Cambiamos la columna 'nota' a un entero común para soportar valores de 0 a 100
            $table->integer('nota')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('calificacions', function (Blueprint $table) {
            // En caso de revertir, puedes volver al estado anterior (ajusta según lo que tenías)
            $table->decimal('nota', 5, 2)->change();
        });
    }
};
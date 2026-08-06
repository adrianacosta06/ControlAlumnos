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
        Schema::create('calificacions', function (Blueprint $table) {
            $table->id();
            
            // Relaciones con las llaves foráneas correctas
            $table->foreignId('alumno_id')->constrained('alumnos')->onDelete('cascade');
            $table->foreignId('materia_id')->constrained('materias')->onDelete('cascade');
            
            // Campos de la calificación
            $table->decimal('nota', 4, 2); // Permite guardar notas con decimales como 9.50 o 10.00
            $table->string('periodo')->nullable(); // Ej: Parcial 1, Bimestre 2, etc.
            $table->text('observaciones')->nullable(); // Notas adicionales opcionales del maestro
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('calificacions');
    }
};
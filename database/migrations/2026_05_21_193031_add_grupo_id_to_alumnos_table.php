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
        Schema::table('alumnos', function (Blueprint $table) {
            // Añadimos la relación con el grupo. 
            // Es nullable por si das de alta un alumno antes de asignarle un salón.
            // set null asegura que si borras un grupo, el alumno no se borre, solo se quede sin salón.
            $table->foreignId('grupo_id')
                ->nullable()
                ->after('user_id') // Lo acomoda visualmente después de la relación con usuarios
                ->constrained('grupos')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('alumnos', function (Blueprint $table) {
            $table->dropForeign(['grupo_id']);
            $table->dropColumn('grupo_id');
        });
    }
};
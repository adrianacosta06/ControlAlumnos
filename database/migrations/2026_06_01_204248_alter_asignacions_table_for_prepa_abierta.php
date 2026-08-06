<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Cambiado a 'asignaciones'
        Schema::table('asignaciones', function (Blueprint $table) {
            
            // Eliminamos la columna de grupo si existe
            if (Schema::hasColumn('asignaciones', 'grupo_id')) {
                $table->dropForeign(['grupo_id']);
                $table->dropColumn('grupo_id');
            }

            // Agregamos la columna para vincular al Alumno
            // Nota: Si tu tabla de alumnos se llama 'alumnos', dejamos constrained('alumnos')
            $table->foreignId('alumno_id')->nullable()->constrained('alumnos')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('asignaciones', function (Blueprint $table) {
            $table->dropForeign(['alumno_id']);
            $table->dropColumn('alumno_id');
            $table->foreignId('grupo_id')->nullable()->constrained('grupos');
        });
    }
};
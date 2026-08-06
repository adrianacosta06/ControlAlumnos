<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('alumnos', function (Blueprint $table) {
            // Define si el alumno es de plan Modular o Examen Global
            $table->string('tipo_programa')->default('modular')->after('matricula');
        });

        Schema::table('calificacions', function (Blueprint $table) {
            // Para saber si la calificación pertenece a una materia o al examen único
            $table->string('tipo_calificacion')->default('materia')->after('nota'); 
            // Hacemos que materia_id sea nulable porque el examen global no ocupa una materia específica
            $table->foreignId('materia_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('alumnos', function (Blueprint $table) {
            $table->dropColumn('tipo_programa');
        });

        Schema::table('calificacions', function (Blueprint $table) {
            $table->dropColumn('tipo_calificacion');
        });
    }
};
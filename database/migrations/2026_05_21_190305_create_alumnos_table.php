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
        Schema::create('alumnos', function (Blueprint $table) {
            $table->id();
            
            // Relación con la tabla de usuarios (cuenta de inicio de sesión)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            // Datos escolares específicos que usa AlumnoResource
            $table->string('matricula')->unique();
            $table->string('grado_grupo')->nullable(); // Ej: "3° A"
            $table->string('telefono_tutor')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alumnos');
    }
};
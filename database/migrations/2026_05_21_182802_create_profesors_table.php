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
        // Forzamos el nombre de la tabla a "profesores"
        Schema::create('profesores', function (Blueprint $table) {
            $table->id();
            
            // Relación con la tabla users (Si borras el usuario, se borra el profesor)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            // Campos específicos del profesor
            $table->string('numero_empleado')->unique();
            $table->string('telefono')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profesores');
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('calificacions', function (Blueprint $table) {
            $table->string('acta')->nullable();
            $table->date('fecha_aplicacion')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('calificacions', function (Blueprint $table) {
            $table->dropColumn(['acta', 'fecha_aplicacion']);
        });
    }
};
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Calificacion extends Model
{
    use HasFactory;

    // 🌟 Asegúrate de que tu variable $fillable incluya los campos así:
    protected $fillable = [
        'alumno_id',
        'materia_id',
        'nota',
        'periodo',
        'observaciones',
        'acta',             // 👈 Agregar este
        'fecha_aplicacion',  // 👈 Agregar este
    ];

    // Tus relaciones abajo (materia, alumno, etc.)...
    public function materia()
    {
        return $this->belongsTo(Materia::class);
    }

    public function alumno()
    {
        return $this->belongsTo(Alumno::class);
    }
}
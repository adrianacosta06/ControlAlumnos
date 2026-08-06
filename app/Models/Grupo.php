<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Grupo extends Model
{
    use HasFactory;

    /**
     * Los atributos que se pueden asignar de forma masiva.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nombre',
        'grado',
        'seccion',
        'turno',
        'ciclo_escolar',
    ];

    /**
     * Relación: Un grupo tiene muchos alumnos inscritos.
     */
    public function alumnos(): HasMany
    {
        return $this->hasMany(Alumno::class);
    }

    /**
     * Relación: Un grupo tiene muchas asignaciones de materias (carga académica).
     */
    public function asignaciones(): HasMany
    {
        return $this->hasMany(Asignacion::class);
    }
}
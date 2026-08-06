<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Materia extends Model
{
    use HasFactory;

    /**
     * Los atributos que se pueden asignar de forma masiva.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nombre',
        'codigo',
    ];

    /**
     * Relación: Una materia tiene muchas asignaciones/vinculaciones de alumnos (Prepa Abierta).
     */
    public function alumnos(): HasMany
    {
        return $this->hasMany(Asignacion::class, 'materia_id');
    }
}
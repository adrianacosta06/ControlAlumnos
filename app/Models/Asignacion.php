<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Asignacion extends Model
{
    use HasFactory;

    // Indicamos explícitamente el nombre de la tabla en plural en español
    protected $table = 'asignaciones';

    // Campos que permitimos que Laravel escriba de forma masiva (Cargamos alumno_id y quitamos grupo_id)
    protected $fillable = [
        'alumno_id',
        'materia_id',
        'profesor_id',
    ];

    /**
     * Relación: La asignación pertenece a un Alumno específico (Prepa Abierta).
     */
    public function alumno(): BelongsTo
    {
        return $this->belongsTo(Alumno::class);
    }

    /**
     * Relación: La asignación pertenece a una Materia específica.
     */
    public function materia(): BelongsTo
    {
        return $this->belongsTo(Materia::class);
    }

    /**
     * Relación: La asignación pertenece a un Profesor específico.
     */
    public function profesor(): BelongsTo
    {
        return $this->belongsTo(Profesor::class);
    }
}
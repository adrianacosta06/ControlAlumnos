<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Alumno extends Model
{
    use HasFactory;

    // Forzamos el nombre de la tabla en plural
    protected $table = 'alumnos';

    // Habilitamos las columnas para poder guardar los datos masivamente
    protected $fillable = [
        'user_id',
        'grupo_id',     
        'matricula',
        'tipo_programa', // Control de planes (modular o global)
        'grado_grupo',
        'telefono',
        'curp',          // 👈 ¡Agregado aquí de forma segura!
    ];

    /**
     * 🌟 MUTATOR: Convierte la CURP automáticamente a MAYÚSCULAS 
     * antes de guardarla en la base de datos.
     */
    public function setCurpAttribute($value): void
    {
        $this->attributes['curp'] = $value ? strtoupper($value) : null;
    }

    /**
     * Relación inversa: Un alumno pertenece a un registro de Usuario (cuenta)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relación inversa: Un alumno pertenece a un Grupo/Salón específico
     */
    public function grupo(): BelongsTo
    {
        return $this->belongsTo(Grupo::class, 'grupo_id');
    }

    /**
     * Relación: Un alumno tiene muchas calificaciones asignadas (Nativo de tu estructura)
     */
    public function calificacions(): HasMany
    {
        return $this->hasMany(Calificacion::class, 'alumno_id');
    }

    /**
     * Relación secundaria: Mapeo compatible para el componente Relationship de Filament
     */
    public function calificaciones(): HasMany
    {
        return $this->hasMany(Calificacion::class, 'alumno_id');
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Profesor extends Model
{
    use HasFactory;

    // Le decimos a Laravel que la tabla se llama profesores (no profesors)
    protected $table = 'profesores';

    protected $fillable = [
        'user_id',
        'numero_empleado',
        'telefono',
    ];

    // Relación: Un profesor pertenece a un Usuario
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
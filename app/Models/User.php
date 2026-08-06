<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Relations\HasOne;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Control de acceso al panel de Filament.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        // 👈 Forzamos el acceso completo en desarrollo para que no te bloquee por error de dedo en el correo o falta de roles
        return true;
    }

    /**
     * Relación: Un usuario puede tener un perfil de Profesor asignado.
     */
    public function profesor(): HasOne
    {
        return $this->hasOne(Profesor::class);
    }

    /**
     * Relación: Un usuario puede tener un perfil de Alumno asignado.
     */
    public function alumno(): HasOne
    {
        return $this->hasOne(Alumno::class);
    }
}
<?php

namespace App\Filament\Resources\AlumnoResource\Pages;

use App\Filament\Resources\AlumnoResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class CreateAlumno extends CreateRecord
{
    protected static string $resource = AlumnoResource::class;

    protected function handleRecordCreation(array $data): \Illuminate\Database\Eloquent\Model
    {
        return DB::transaction(function () use ($data) {
            // 1. Extraemos los datos del usuario directamente del formulario
            $name = $data['name'] ?? null;
            $email = $data['email'] ?? null;
            $password = $data['password'] ?? null;

            // 2. Crear el usuario para el acceso al sistema
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => $password ? bcrypt($password) : null,
            ]);

            // 3. Asignar el rol correspondiente mediante Spatie
            $user->assignRole('alumno');

            // 4. Crear el expediente escolar en la tabla de alumnos amarrado al ID generado (Con CURP incluida)
            return static::getModel()::create([
                'user_id' => $user->id,
                'grupo_id' => $data['grupo_id'] ?? null, 
                'matricula' => $data['matricula'],
                'curp' => $data['curp'] ?? null, // 👈 ¡Guardado de CURP agregado aquí!
                'tipo_programa' => $data['tipo_programa'] ?? 'modular',
                'grado_grupo' => $data['grado_grupo'] ?? null,
                'telefono_tutor' => $data['telefono_tutor'] ?? null,
            ]);
        });
    }

    /**
     * Redirecciona a la tabla de lista de alumnos después de crear.
     */
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
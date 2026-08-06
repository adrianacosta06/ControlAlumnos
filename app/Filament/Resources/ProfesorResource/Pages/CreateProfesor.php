<?php

namespace App\Filament\Resources\ProfesorResource\Pages;

use App\Filament\Resources\ProfesorResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class CreateProfesor extends CreateRecord
{
    protected static string $resource = ProfesorResource::class;

    protected function handleRecordCreation(array $data): \Illuminate\Database\Eloquent\Model
    {
        return DB::transaction(function () use ($data) {
            // 1. Crear el usuario usando los campos que vienen directo del formulario
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
            ]);

            // 2. Asignar el rol de Spatie
            $user->assignRole('maestro');

            // 3. Crear el profesor amarrado a ese ID de usuario
            return static::getModel()::create([
                'user_id' => $user->id,
                'numero_empleado' => $data['numero_empleado'],
                'telefono' => $data['telefono'] ?? null,
            ]);
        });
    }

    /**
     * Redirecciona a la tabla de lista de profesores después de crear un registro.
     */
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
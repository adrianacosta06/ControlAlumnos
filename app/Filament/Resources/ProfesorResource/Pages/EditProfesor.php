<?php

namespace App\Filament\Resources\ProfesorResource\Pages;

use App\Filament\Resources\ProfesorResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\DB;

class EditProfesor extends EditRecord
{
    protected static string $resource = ProfesorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    /**
     * Carga los datos del usuario en el formulario al abrir la pantalla de edición
     */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Traemos el registro del usuario vinculado a este profesor
        $user = $this->record->user;

        if ($user) {
            $data['name'] = $user->name;
            $data['email'] = $user->email;
        }

        return $data;
    }

    /**
     * Procesa la actualización del usuario y del profesor en la base de datos
     */
    protected function handleRecordUpdate(\Illuminate\Database\Eloquent\Model $record, array $data): \Illuminate\Database\Eloquent\Model
    {
        DB::transaction(function () use ($record, $data) {
            // 1. Preparar datos para el usuario
            $userData = [
                'name' => $data['name'],
                'email' => $data['email'],
            ];

            // Si se escribió una contraseña nueva, la actualizamos; si no, se ignora
            if (!empty($data['password'])) {
                $userData['password'] = $data['password'];
            }

            $record->user->update($userData);

            // 2. Actualizar datos propios del profesor
            $record->update([
                'numero_empleado' => $data['numero_empleado'],
                'telefono' => $data['telefono'] ?? null,
            ]);
        });

        return $record;
    }

    /**
     * Redirecciona a la tabla de lista de profesores después de editar un registro.
     */
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
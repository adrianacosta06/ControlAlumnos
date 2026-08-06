<?php

namespace App\Filament\Resources\AlumnoResource\Pages;

use App\Filament\Resources\AlumnoResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class EditAlumno extends EditRecord
{
    protected static string $resource = AlumnoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    /**
     * Rellena el formulario con los datos del usuario vinculado al cargar la página
     */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        $alumno = $this->getRecord();
        
        if ($alumno->user) {
            $data['name'] = $alumno->user->name;
            $data['email'] = $alumno->user->email;
        }

        return $data;
    }

    /**
     * Procesa la actualización de la cuenta y el expediente del alumno simultáneamente
     */
    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        return DB::transaction(function () use ($record, $data) {
            // Actualizar la cuenta del usuario vinculado
            if ($record->user) {
                $userUpdateData = [
                    'name' => $data['name'] ?? $record->user->name,
                    'email' => $data['email'] ?? $record->user->email,
                ];

                if (!empty($data['password'])) {
                    $userUpdateData['password'] = bcrypt($data['password']);
                }

                $record->user->update($userUpdateData);
            }

            // Actualizar el expediente del alumno (Incluyendo la CURP)
            $record->update([
                'grupo_id' => $data['grupo_id'] ?? null,
                'matricula' => $data['matricula'],
                'curp' => $data['curp'] ?? null, // 👈 ¡Guardado de CURP agregado aquí!
                'tipo_programa' => $data['tipo_programa'] ?? 'modular',
                'grado_grupo' => $data['grado_grupo'] ?? null,
                'telefono_tutor' => $data['telefono_tutor'] ?? null,
            ]);

            return $record;
        });
    }

    /**
     * Redirecciona de vuelta a la lista de alumnos al guardar los cambios con éxito
     */
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
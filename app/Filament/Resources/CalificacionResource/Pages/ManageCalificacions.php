<?php

namespace App\Filament\Resources\CalificacionResource\Pages;

use App\Filament\Resources\CalificacionResource;
use Filament\Resources\Pages\ManageRecords;

class ManageCalificacions extends ManageRecords
{
    protected static string $resource = CalificacionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Se remueve el CreateAction para que el alumno no pueda agregar notas por su cuenta
        ];
    }
}
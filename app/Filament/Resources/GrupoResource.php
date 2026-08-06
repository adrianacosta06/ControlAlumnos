<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GrupoResource\Pages;
use App\Models\Grupo;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class GrupoResource extends Resource
{
    protected static ?string $model = Grupo::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap'; 

    protected static ?string $modelLabel = 'Grupo';
    protected static ?string $pluralModelLabel = 'Grupos';
    protected static ?string $navigationGroup = 'Control Escolar';

    /**
     * ❌ DESACTIVADO PARA PREPA ABIERTA
     * Retornar false hace que el recurso desaparezca por completo del menú lateral 
     * de Filament para TODOS los roles, eliminando el concepto de grados y grupos.
     */
    public static function canViewAny(): bool
    {
        return false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // El formulario queda obsoleto al desactivar el recurso
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // La tabla queda obsoleta al desactivar el recurso
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGrupos::route('/'),
            'create' => Pages\CreateGrupo::route('/create'),
            'edit' => Pages\EditGrupo::route('/{record}/edit'),
        ];
    }
}
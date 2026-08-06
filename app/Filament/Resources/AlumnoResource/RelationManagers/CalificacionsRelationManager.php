<?php

namespace App\Filament\Resources\AlumnoResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;

class CalificacionsRelationManager extends RelationManager
{
    protected static string $relationship = 'calificacions';
    
    protected static ?string $title = 'Calificaciones del Alumno';
    protected static ?string $modelLabel = 'Calificación';

    protected function getTableEloquentQuery(): Builder
    {
        $query = parent::getTableEloquentQuery();
        $user = Auth::user();

        if (!$user) return $query;

        if ($user->hasAnyRole(['super-admin', 'superadmin', 'admin'])) {
            return $query;
        }

        if ($user->hasAnyRole(['maestro', 'profesor'])) {
            $profesorId = $user->profesor?->id;

            return $query->whereIn('materia_id', function ($subquery) use ($profesorId) {
                $subquery->select('materia_id')
                    ->from('asignaciones')
                    ->where('profesor_id', $profesorId ?? 0);
            });
        }

        return $query;
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('materia_id')
                    ->label('Materia / Asignatura')
                    ->relationship('materia', 'nombre')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->options(function () {
                        $user = Auth::user();
                        if ($user && $user->hasAnyRole(['maestro', 'profesor'])) {
                            return \App\Models\Materia::whereIn('id', function ($subquery) use ($user) {
                                $subquery->select('materia_id')
                                    ->from('asignaciones')
                                    ->where('profesor_id', $user->profesor?->id ?? 0);
                            })->pluck('nombre', 'id');
                        }
                        return \App\Models\Materia::pluck('nombre', 'id');
                    })
                    ->native(false),

                Forms\Components\TextInput::make('nota')
                    ->label('Calificación')
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(100)
                    ->required()
                    ->placeholder('Ej: 85'),

                Forms\Components\Select::make('periodo')
                    ->label('Intento / Instancia de Evaluación')
                    ->options(function ($livewire) {
                        $alumno = $livewire->getOwnerRecord();
                        if ($alumno && $alumno->tipo_programa === 'global') {
                            return ['Examen Final' => 'Examen Final'];
                        }
                        return [
                            'Intento 1' => 'Intento 1',
                            'Intento 2' => 'Intento 2',
                            'Intento 3' => 'Intento 3',
                            'Examen Final' => 'Examen Final',
                        ];
                    })
                    ->native(false)
                    ->required(),

                Forms\Components\TextInput::make('acta')
                    ->label('Acta')
                    ->placeholder('Ej: 410126170300754'),

                Forms\Components\DatePicker::make('fecha_aplicacion')
                    ->label('Fecha de Aplicación')
                    ->native(false)
                    ->displayFormat('d/m/Y'),

                Forms\Components\Textarea::make('observaciones')
                    ->label('Observaciones (Opcional)')
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        $user = Auth::user();
        $isAlumno = $user?->hasRole('alumno');
        $isAdmin = $user?->hasAnyRole(['super-admin', 'superadmin', 'admin']);

        return $table
            ->recordTitleAttribute('nota')
            ->columns([
                Tables\Columns\TextColumn::make('materia.nombre')
                    ->label('Materia')
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('nota')
                    ->label('Calificación')
                    ->badge()
                    ->color(fn (string $state): string => match (true) {
                        (float)$state >= 60.0 => 'success',
                        default => 'danger',
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('acta')
                    ->label('Acta')
                    ->placeholder('-'),

                Tables\Columns\TextColumn::make('fecha_aplicacion')
                    ->label('Fecha Aplicación')
                    ->date('d/m/Y')
                    ->placeholder('-'),
                    
                Tables\Columns\TextColumn::make('periodo')
                    ->label('Ocasión / Intento'),
            ])
            ->filters([])
            ->headerActions([
                Tables\Actions\Action::make('printBoletaCompleta')
                    ->label('Imprimir Boleta')
                    ->icon('heroicon-o-printer')
                    ->color('info')
                    ->url(function ($livewire) {
                        $alumno = $livewire->getOwnerRecord();
                        $primeraCalificacion = $alumno?->calificacions()->first();
                        return $primeraCalificacion 
                            ? route('alumno.boleta.print', ['calificacion' => $primeraCalificacion->id])
                            : '#';
                    })
                    ->openUrlInNewTab()
                    ->disabled(fn ($livewire) => $livewire->getOwnerRecord()?->calificacions()->count() === 0),

                Tables\Actions\CreateAction::make()
                    ->modalHeading('Registrar Nueva Calificación')
                    ->visible(!$isAlumno),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->modalHeading('Editar Calificación')
                    ->visible(!$isAlumno),

                Tables\Actions\DeleteAction::make()
                    ->visible(fn () => $isAdmin),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ])->visible(fn () => $isAdmin),
            ]);
    }
}
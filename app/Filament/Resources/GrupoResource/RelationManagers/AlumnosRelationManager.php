<?php

namespace App\Filament\Resources\GrupoResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;

class AlumnosRelationManager extends RelationManager
{
    protected static string $relationship = 'alumnos';

    protected static ?string $title = 'Alumnos Inscritos';
    protected static ?string $modelLabel = 'Alumno';
    protected static ?string $pluralModelLabel = 'Alumnos';

    public static function canViewForRecord($ownerRecord, string $pageClass): bool
    {
        $user = Auth::user();

        if (!$user) {
            return false;
        }

        if ($user->hasAnyRole(['super-admin', 'superadmin', 'admin'])) {
            return true;
        }

        if ($user->hasAnyRole(['maestro', 'profesor'])) {
            $profesorId = $user->profesor?->id;

            if (!$profesorId) {
                return false;
            }

            return \Illuminate\Support\Facades\DB::table('asignaciones')
                ->where('profesor_id', $profesorId)
                ->where('grupo_id', $ownerRecord->id)
                ->exists();
        }

        if ($user->hasRole('alumno')) {
            return $user->alumno?->grupo_id === $ownerRecord->id;
        }

        return false;
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('matricula')
                    ->label('Matrícula')
                    ->required(),
                Forms\Components\TextInput::make('grado_grupo')
                    ->label('Grado y Grupo Interno'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            // 🔒 FILTRO DE PRIVACIDAD: Si es Alumno, SOLO se ve a sí mismo en la lista
            ->modifyQueryUsing(function (Builder $query) {
                $user = Auth::user();
                if ($user && $user->hasRole('alumno')) {
                    $alumnoId = $user->alumno?->id ?? 0;
                    return $query->where('id', $alumnoId);
                }
                return $query;
            })
            ->recordTitleAttribute('user.name')
            ->columns([
                Tables\Columns\TextColumn::make('matricula')
                    ->label('Matrícula')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Nombre Completo')
                    ->searchable()
                    ->sortable(),
            ])
            ->filters([])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->visible(fn () => !Auth::user()->hasRole('alumno')),
            ])
            ->actions([
                
                // 📄 ACCIÓN 1: Ver Mis Calificaciones e Imprimir (EXCLUSIVO PARA ALUMNOS)
                Tables\Actions\Action::make('verMisCalificaciones')
                    ->label('Mis Calificaciones')
                    ->icon('heroicon-o-academic-cap')
                    ->color('success')
                    ->visible(fn () => Auth::user()->hasRole('alumno')) // 👈 Solo visible para alumnos
                    ->mountUsing(function (Forms\ComponentContainer $form, $record) {
                        $form->fill([
                            'calificacions' => $record->calificacions()->get()->toArray(),
                        ]);
                    })
                    ->form([
                        Forms\Components\Repeater::make('calificacions')
                            ->label('Tu Historial Académico')
                            ->schema([
                                Forms\Components\Grid::make(4)
                                    ->schema([
                                        Forms\Components\Select::make('materia_id')
                                            ->label('Materia')
                                            ->options(\App\Models\Materia::pluck('nombre', 'id'))
                                            ->disabled(),

                                        Forms\Components\TextInput::make('periodo')
                                            ->label('Periodo')
                                            ->disabled(),

                                        Forms\Components\TextInput::make('nota')
                                            ->label('Calificación')
                                            ->disabled(),

                                        Forms\Components\TextInput::make('observaciones')
                                            ->label('Observaciones')
                                            ->placeholder('Sin comentarios')
                                            ->disabled(),
                                    ]),
                            ])
                            ->addable(false) 
                            ->deletable(false) 
                            ->reorderable(false),
                    ])
                    // 🖨️ Ajuste del botón usando Media Queries para mandar a la cola de impresión de forma nativa
                    ->modalSubmitAction(fn ($action) => $action
                        ->label('🖨️ Imprimir Boleta')
                        ->color('info')
                        ->extraAttributes([
                            'onclick' => "
                                var style = document.createElement('style');
                                style.innerHTML = ' \
                                    @media print { \
                                        body * { display: none !important; } \
                                        .fi-modal-window, .fi-modal-window * { display: block !important; } \
                                        .fi-modal-window { position: absolute; left: 0; top: 0; width: 100%; border: none !important; box-shadow: none !important; } \
                                        button, .fi-modal-close-btn, .fi-modal-footer, header { display:none !important; } \
                                    } \
                                '; \
                                document.head.appendChild(style); \
                                window.print(); \
                                style.remove(); \
                            "
                        ])
                    )
                    ->modalCancelAction(fn ($action) => $action->label('Cerrar')),


                // 📝 ACCIÓN 2: Ver / Modificar Notas (SOLO DOCENTES Y ADMINS)
                Tables\Actions\Action::make('gestionarCalificaciones')
                    ->label('Ver / Modificar Notas')
                    ->icon('heroicon-o-pencil-square')
                    ->color('info')
                    ->visible(fn () => !Auth::user()->hasRole('alumno')) // Oculto para alumnos
                    ->mountUsing(function (Forms\ComponentContainer $form, $record) {
                        $user = Auth::user();

                        if ($user && $user->hasAnyRole(['super-admin', 'superadmin', 'admin'])) {
                            $form->fill([
                                'calificacions' => $record->calificacions()->get()->toArray(),
                            ]);
                        } elseif ($user && $user->hasAnyRole(['maestro', 'profesor'])) {
                            $profesorId = $user->profesor?->id ?? 0;
                            
                            $notasDelDocente = $record->calificacions()
                                ->whereIn('materia_id', function ($subquery) use ($profesorId) {
                                    $subquery->select('materia_id')
                                        ->from('asignaciones')
                                        ->where('profesor_id', $profesorId);
                                })->get()->toArray();

                            $form->fill([
                                'calificacions' => $notasDelDocente,
                            ]);
                        }
                    })
                    ->form([
                        Forms\Components\Repeater::make('calificacions')
                            ->label('Historial y Modificación de Calificaciones')
                            ->schema([
                                Forms\Components\Grid::make(4)
                                    ->schema([
                                        Forms\Components\Select::make('materia_id')
                                            ->label('Materia')
                                            ->options(\App\Models\Materia::pluck('nombre', 'id'))
                                            ->disabled()
                                            ->dehydrated() 
                                            ->required(),

                                        Forms\Components\Select::make('periodo')
                                            ->label('Periodo')
                                            ->options([
                                                'Parcial 1' => 'Parcial 1',
                                                'Parcial 2' => 'Parcial 2',
                                                'Parcial 3' => 'Parcial 3',
                                                'Examen Final' => 'Examen Final',
                                            ])
                                            ->native(false)
                                            ->required(),

                                        Forms\Components\TextInput::make('nota')
                                            ->label('Calificación')
                                            ->numeric()
                                            ->integer() 
                                            ->minValue(0)
                                            ->maxValue(100) 
                                            ->required(),

                                        Forms\Components\TextInput::make('observaciones')
                                            ->label('Observaciones')
                                            ->placeholder('Sin comentarios'),
                                    ]),
                            ])
                            ->addable(false) 
                            ->deletable(true) 
                            ->reorderable(false),
                    ])
                    ->action(function ($record, array $data): void {
                        if (isset($data['calificacions'])) {
                            foreach ($data['calificacions'] as $notaData) {
                                if (isset($notaData['id'])) {
                                    $record->calificacions()->where('id', $notaData['id'])->update([
                                        'periodo' => $notaData['periodo'],
                                        'nota' => $notaData['nota'],
                                        'observaciones' => $notaData['observaciones'] ?? null,
                                    ]);
                                }
                            }
                        }
                    })
                    ->successNotificationTitle('¡Calificaciones actualizadas correctamente!'),

                // 🟢 ACCIÓN 3: Asignar Nota (SOLO DOCENTES Y ADMINS)
                Tables\Actions\Action::make('subirCalificacion')
                    ->label('Asignar Nota')
                    ->icon('heroicon-o-document-plus')
                    ->color('success')
                    ->visible(fn () => !Auth::user()->hasRole('alumno')) // Oculto para alumnos
                    ->form([
                        Forms\Components\Select::make('materia_id')
                            ->label('Materia / Asignatura')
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
                            }),

                        Forms\Components\TextInput::make('nota')
                            ->label('Calificación / Nota')
                            ->numeric()
                            ->integer() 
                            ->minValue(0)
                            ->maxValue(100) 
                            ->required(),

                        Forms\Components\Select::make('periodo')
                            ->label('Periodo / Bloque')
                            ->options([
                                'Parcial 1' => 'Parcial 1',
                                'Parcial 2' => 'Parcial 2',
                                'Parcial 3' => 'Parcial 3',
                                'Examen Final' => 'Examen Final',
                            ])
                            ->native(false)
                            ->required(),

                        Forms\Components\Textarea::make('observaciones')
                            ->label('Observaciones (Opcional)')
                            ->rows(2),
                    ])
                    ->action(function (array $data, $record): void {
                        $record->calificacions()->create([
                            'materia_id'    => $data['materia_id'],
                            'nota'          => $data['nota'],
                            'periodo'       => $data['periodo'],
                            'observaciones' => $data['observaciones'],
                        ]);
                    })
                    ->successNotificationTitle('¡Calificación guardada con éxito!'),

                Tables\Actions\EditAction::make()->visible(fn () => !Auth::user()->hasRole('alumno')),
                Tables\Actions\DeleteAction::make()->label('Quitar del Grupo')->visible(fn () => !Auth::user()->hasRole('alumno')),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ])->visible(fn () => !Auth::user()->hasRole('alumno')),
            ]);
    }
}
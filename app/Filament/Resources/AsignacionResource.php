<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AsignacionResource\Pages;
use App\Models\Asignacion;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class AsignacionResource extends Resource
{
    protected static ?string $model = Asignacion::class;

    protected static ?string $navigationIcon = 'heroicon-o-arrow-path-rounded-square'; 

    protected static ?string $modelLabel = 'Asignación de Asesoría';
    protected static ?string $pluralModelLabel = 'Asignación de Asesorías';
    protected static ?string $navigationGroup = 'Control Escolar';

    public static function canViewAny(): bool
    {
        $user = Auth::user();
        return $user ? $user->hasAnyRole(['super-admin', 'superadmin', 'admin']) : false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Vinculación Académica Libre')
                    ->description('Conecte directamente a un estudiante con su asesor para un módulo específico del plan de estudios.')
                    ->icon('heroicon-o-user-group')
                    ->schema([
                        
                        // 🎓 SELECTOR DE ALUMNO REPARADO CON BÚSQUEDA ASOCIADA
                        Forms\Components\Select::make('alumno_id')
                            ->label('Estudiante Inscrito')
                            ->relationship(
                                name: 'alumno', 
                                titleAttribute: 'id',
                                modifyQueryUsing: fn ($query) => $query->with('user')
                            )
                            ->getOptionLabelFromRecordUsing(fn ($record) => "🎓 {$record->user?->name}")
                            ->searchable(['id']) // Requerido por consistencia interna
                            ->getSearchResultsUsing(function (string $search) {
                                return \App\Models\Alumno::whereHas('user', function ($q) use ($search) {
                                    $q->where('name', 'like', "%{$search}%");
                                })->get()->mapWithKeys(fn ($alumno) => [$alumno->id => "🎓 {$alumno->user?->name}"]);
                            })
                            ->preload()
                            ->required()
                            ->native(false),

                        // 📚 SELECTOR DE MATERIA/MÓDULO OPTIMIZADO
                        Forms\Components\Select::make('materia_id')
                            ->label('Módulo / Materia')
                            ->relationship(
                                name: 'materia', 
                                titleAttribute: 'nombre',
                                modifyQueryUsing: fn ($query) => $query->orderBy('nombre', 'asc') 
                            )
                            ->searchable()
                            ->preload()
                            ->loadingMessage('Cargando catálogo de módulos...')
                            ->noSearchResultsMessage('No se encontró ningún módulo con ese nombre.')
                            ->required()
                            ->native(false),

                        // 👨‍🏫 SELECTOR DE PROFESOR REPARADO CON BÚSQUEDA ASOCIADA
                        Forms\Components\Select::make('profesor_id')
                            ->label('Asesor Docente asignado')
                            ->relationship(
                                name: 'profesor', 
                                titleAttribute: 'id',
                                modifyQueryUsing: fn ($query) => $query->with('user')
                            )
                            ->getOptionLabelFromRecordUsing(fn ($record) => "👨‍🏫 {$record->user?->name}")
                            ->searchable(['id'])
                            ->getSearchResultsUsing(function (string $search) {
                                return \App\Models\Profesor::whereHas('user', function ($q) use ($search) {
                                    $q->where('name', 'like', "%{$search}%");
                                })->get()->mapWithKeys(fn ($profesor) => [$profesor->id => "👨‍🏫 {$profesor->user?->name}"]);
                            })
                            ->preload()
                            ->required()
                            ->native(false),

                    ])->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // 🔍 Lupa de la tabla global para Alumnos
                Tables\Columns\TextColumn::make('alumno.user.name')
                    ->label('Estudiante')
                    ->icon('heroicon-o-user')
                    ->iconColor('gray')
                    ->weight('bold')
                    ->default('⚠️ Sin Alumno Asignado')
                    ->color(fn ($record) => $record->alumno ? 'default' : 'danger')
                    ->searchable(query: function ($query, string $search) {
                        $query->whereHas('alumno.user', function ($q) use ($search) {
                            $q->where('name', 'like', "%{$search}%");
                        });
                    })
                    ->sortable(),

                // 🔍 Lupa de la tabla global para Profesores
                Tables\Columns\TextColumn::make('profesor.user.name')
                    ->label('Asesor Autorizado')
                    ->description('Personal Docente')
                    ->weight('medium')
                    ->icon('heroicon-o-academic-cap')
                    ->iconColor('success')
                    ->searchable(query: function ($query, string $search) {
                        $query->whereHas('profesor.user', function ($q) use ($search) {
                            $q->where('name', 'like', "%{$search}%");
                        });
                    })
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Fecha de Alta')
                    ->date('d/m/Y')
                    ->color('gray')
                    ->sortable(),
            ])
            ->defaultSort('id', 'desc')
            ->groups([
                Tables\Grouping\Group::make('materia.nombre')
                    ->label('Módulo Académico')
                    ->collapsible(),
            ])
            ->defaultGroup('materia.nombre')
            
            ->filters([
                
                // 1. Filtro para Materia/Módulo
                Tables\Filters\SelectFilter::make('materia_id')
                    ->label('Filtrar por Módulo')
                    ->relationship(
                        name: 'materia', 
                        titleAttribute: 'nombre',
                        modifyQueryUsing: fn ($query) => $query->orderBy('nombre', 'asc')
                    )
                    ->searchable()
                    ->preload()
                    ->native(false),

                // 2. Filtro para Alumnos (Lupa interna corregida usando Query dinámico)
                Tables\Filters\SelectFilter::make('alumno_id')
                    ->label('Filtrar por Estudiante')
                    ->relationship(
                        name: 'alumno',
                        titleAttribute: 'id',
                        modifyQueryUsing: fn ($query) => $query->with('user')
                    )
                    ->getOptionLabelFromRecordUsing(fn ($record) => "🎓 {$record->user?->name}")
                    ->searchable()
                    ->getSearchResultsUsing(function (string $search) {
                        return \App\Models\Alumno::whereHas('user', function ($q) use ($search) {
                            $q->where('name', 'like', "%{$search}%");
                        })->get()->mapWithKeys(fn ($alumno) => [$alumno->id => "🎓 {$alumno->user?->name}"]);
                    })
                    ->preload()
                    ->native(false),

                // 3. Filtro para Profesor/Asesor (Lupa interna corregida usando Query dinámico)
                Tables\Filters\SelectFilter::make('profesor_id')
                    ->label('Filtrar por Asesor')
                    ->relationship(
                        name: 'profesor',
                        titleAttribute: 'id',
                        modifyQueryUsing: fn ($query) => $query->with('user')
                    )
                    ->getOptionLabelFromRecordUsing(fn ($record) => "👨‍🏫 {$record->user?->name}")
                    ->searchable()
                    ->getSearchResultsUsing(function (string $search) {
                        return \App\Models\Profesor::whereHas('user', function ($q) use ($search) {
                            $q->where('name', 'like', "%{$search}%");
                        })->get()->mapWithKeys(fn ($profesor) => [$profesor->id => "👨‍🏫 {$profesor->user?->name}"]);
                    })
                    ->preload()
                    ->native(false),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->button()
                    ->color('warning'),
                Tables\Actions\DeleteAction::make()
                    ->button()
                    ->color('danger'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAsignacions::route('/'),
            'create' => Pages\CreateAsignacion::route('/create'),
            'edit' => Pages\EditAsignacion::route('/{record}/edit'),
        ];
    }
}
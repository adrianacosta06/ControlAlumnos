<?php

namespace App\Filament\Resources\MateriaResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class AlumnosRelationManager extends RelationManager
{
    protected static string $relationship = 'alumnos';

    // Título que aparecerá arriba de la tabla dentro de la materia
    protected static ?string $title = 'Estudiantes Inscritos en este Módulo';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('alumno_id')
                    ->label('Seleccionar Estudiante')
                    ->relationship('alumno', 'id')
                    ->getOptionLabelFromRecordUsing(fn ($record) => "🎓 {$record->user->name}")
                    ->searchable()
                    ->preload()
                    ->required()
                    ->native(false),

                Forms\Components\Select::make('profesor_id')
                    ->label('Asesor Asignado para este Alumno')
                    ->relationship('profesor', 'id')
                    ->getOptionLabelFromRecordUsing(fn ($record) => "👨‍🏫 {$record->user->name}")
                    ->searchable()
                    ->preload()
                    ->required()
                    ->native(false),
            ])->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                Tables\Columns\TextColumn::make('alumno.user.name')
                    ->label('Estudiante')
                    ->weight('bold')
                    ->searchable()
                    ->icon('heroicon-o-user'),

                Tables\Columns\TextColumn::make('profesor.user.name')
                    ->label('Asesor Autorizado')
                    ->icon('heroicon-o-academic-cap')
                    ->iconColor('success')
                    ->searchable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Fecha de Inscripción')
                    ->date('d/m/Y')
                    ->color('gray'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                // Botón elegante para meter un alumno a ESTA materia en específico
                Tables\Actions\CreateAction::make()
                    ->label('Inscribir Alumno a este Módulo')
                    ->icon('heroicon-o-plus-circle')
                    ->color('indigo'),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->iconButton()->color('warning'),
                Tables\Actions\DeleteAction::make()
                    ->label('Dar de baja')
                    ->modalHeading('¿Dar de baja de este módulo?')
                    ->iconButton()
                    ->color('danger'),
            ]);
    }
}
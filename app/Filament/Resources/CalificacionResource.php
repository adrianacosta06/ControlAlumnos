<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CalificacionResource\Pages;
use App\Models\Calificacion;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;

class CalificacionResource extends Resource
{
    protected static ?string $model = Calificacion::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationLabel = 'Mis Calificaciones';
    protected static ?string $title = 'Boleta de Calificaciones';
    protected static ?string $modelLabel = 'Calificación';
    protected static ?string $pluralModelLabel = 'Mis Calificaciones';

    public static function canViewAny(): bool
    {
        return Auth::user()->hasRole('alumno');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function (Builder $query) {
                $user = Auth::user();
                $alumnoId = $user->alumno?->id ?? 0;
                return $query->where('alumno_id', $alumnoId);
            })
            ->columns([
                Tables\Columns\TextColumn::make('materia.nombre')
                    ->label('Materia / Asignatura')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('periodo')
                    ->label('Periodo / Bloque')
                    ->sortable(),

                Tables\Columns\TextColumn::make('nota')
                    ->label('Calificación')
                    ->badge()
                    ->color(fn (string $state): string => match (true) {
                        $state >= 70 => 'success',
                        default => 'danger',
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('observaciones')
                    ->label('Observaciones / Comentarios')
                    ->placeholder('Sin observaciones'),
            ])
            ->filters([])
            // 🌟 Dejamos los headerActions vacíos para desaparecer por completo el botón de imprimir
            ->headerActions([])
            ->actions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageCalificacions::route('/'),
        ];
    }
}
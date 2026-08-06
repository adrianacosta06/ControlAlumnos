<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProfesorResource\Pages;
use App\Models\Profesor;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Validation\Rules\Unique;
use Illuminate\Support\Facades\Auth; // 👈 Importamos Auth para controlar la visibilidad del menú

class ProfesorResource extends Resource
{
    protected static ?string $model = Profesor::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap'; // Icono de birrete escolar

    protected static ?string $modelLabel = 'Profesor';
    protected static ?string $pluralModelLabel = 'Profesores';

    /**
     * Restringe el acceso a este recurso en el menú lateral.
     * Solo los administradores pueden ver y gestionar los profesores.
     */
    public static function canViewAny(): bool
    {
        $user = Auth::user();
        
        if (!$user) {
            return false;
        }

        // Si es administrador, le permitimos ver el menú; si es maestro, se le oculta por completo
        return $user->hasAnyRole(['super-admin', 'superadmin', 'admin']);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Sección de datos de la cuenta de usuario
                Forms\Components\Section::make('Datos de la Cuenta')
                    ->description('Información para el inicio de sesión')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nombre Completo')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('email')
                            ->label('Correo Electrónico')
                            ->email()
                            ->required()
                            ->unique(
                                table: 'users',
                                column: 'email',
                                modifyRuleUsing: function (Unique $rule, $record) {
                                    // Si estamos editando un profesor, ignoramos el ID del usuario vinculado a él
                                    return $record ? $rule->ignore($record->user_id) : $rule;
                                }
                            )
                            ->maxLength(255),
                        Forms\Components\TextInput::make('password')
                            ->label('Contraseña')
                            ->password()
                            ->dehydrated(fn ($state) => filled($state)) // Solo guarda si se escribe algo
                            ->required(fn (string $context): bool => $context === 'create') // Requerido solo al crear
                            ->maxLength(255),
                    ])->columns(2),

                // Sección de datos específicos del profesor
                Forms\Components\Section::make('Datos Laborales')
                    ->schema([
                        Forms\Components\TextInput::make('numero_empleado')
                            ->label('Número de Empleado')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        Forms\Components\TextInput::make('telefono')
                            ->label('Teléfono de Contacto')
                            ->tel()
                            ->maxLength(255),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // Traemos el nombre y correo desde la relación 'user'
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Nombre del Profesor')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('user.email')
                    ->label('Correo Electrónico')
                    ->searchable(),
                Tables\Columns\TextColumn::make('numero_empleado')
                    ->label('N° Empleado')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('telefono')
                    ->label('Teléfono'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Fecha de Alta')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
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
            'index' => Pages\ListProfesors::route('/'),
            'create' => Pages\CreateProfesor::route('/create'),
            'edit' => Pages\EditProfesor::route('/{record}/edit'),
        ];
    }
}
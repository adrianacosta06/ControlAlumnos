<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AlumnoResource\Pages;
use App\Filament\Resources\AlumnoResource\RelationManagers\CalificacionsRelationManager; 
use App\Models\Alumno;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder; 
use Illuminate\Support\Facades\Auth;      

class AlumnoResource extends Resource
{
    protected static ?string $model = Alumno::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group'; 

    protected static ?string $modelLabel = 'Alumno';
    protected static ?string $pluralModelLabel = 'Alumnos';
    protected static ?string $navigationGroup = 'Control Escolar';

    // Ahora los maestros también pueden entrar aquí para ver sus alumnos asignados
    public static function canViewAny(): bool
    {
        $user = Auth::user();
        if (!$user) return false;

        return $user->hasAnyRole(['super-admin', 'superadmin', 'admin', 'maestro', 'profesor']);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // 🔐 SECCIÓN DE CUENTA
                Forms\Components\Section::make('Datos de la Cuenta')
                    ->description('Información para el acceso del alumno al sistema')
                    ->schema([
                        Forms\Components\TextInput::make('name') 
                            ->label('Nombre Completo')
                            ->required()
                            ->maxLength(255)
                            ->autocomplete('off'),

                        Forms\Components\TextInput::make('email') 
                            ->label('Correo Electrónico')
                            ->email()
                            ->required()
                            ->unique(
                                table: 'users', 
                                column: 'email', 
                                ignoreRecord: false,
                                modifyRuleUsing: fn ($rule, string $context, ?Alumno $record) => 
                                    $context === 'edit' && $record?->user_id
                                        ? $rule->ignore($record->user_id, 'id')
                                        : $rule
                            )
                            ->maxLength(255)
                            ->autocomplete('off'),

                        Forms\Components\TextInput::make('password') 
                            ->label('Contraseña')
                            ->password()
                            ->dehydrated(fn ($state) => filled($state)) 
                            ->required(fn (string $context): bool => $context === 'create') 
                            ->maxLength(255)
                            ->autocomplete('new-password'),
                    ])->columns(3),

                // 🏫 SECCIÓN DE DATOS ESCOLARES
                Forms\Components\Section::make('Datos Escolares / Modalidad')
                    ->schema([
                        Forms\Components\TextInput::make('matricula')
                            ->label('Matrícula')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255)
                            ->autocomplete('off'),

                        // 🌟 NUEVO CAMPO CURP CON VALIDACIÓN MÉXICANA OFICIAL
                        Forms\Components\TextInput::make('curp')
                            ->label('CURP')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(18)
                            ->minLength(18)
                            ->placeholder('ABCD123456XYZABC00')
                            ->autocomplete('off')
                            // Convierte automáticamente lo que escriba el usuario a mayúsculas
                            ->extraInputAttributes(['style' => 'text-transform: uppercase;'])
                            // Expresión regular oficial del Gobierno Mexicano para validar CURP
                            ->regex('/^[A-Z]{4}[0-9]{6}[HM][A-Z]{5}[A-Z0-9]{1}[0-9]{1}$/')
                            ->validationMessages([
                                'regex' => 'El formato de la CURP no es válido.',
                            ]),

                        Forms\Components\Select::make('tipo_programa')
                            ->label('Tipo de Programa')
                            ->options([
                                'modular' => 'Plan Modular (Por Materias)',
                                'global' => 'Examen Global Único',
                            ])
                            ->required()
                            ->default('modular')
                            ->live() 
                            ->native(false),

                        Forms\Components\TextInput::make('telefono_tutor')
                            ->label('Teléfono de Contacto / Tutor')
                            ->tel()
                            ->maxLength(255),
                    ])->columns(4), // Cambiado a 4 columnas para que quepa todo perfectamente alineado
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('matricula')
                    ->label('Matrícula')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('Nombre del Alumno')
                    ->weight('bold')
                    ->searchable()
                    ->sortable(),

                // 🌟 COLUMNA DE CURP AGREGADA EN LA TABLA principal
                Tables\Columns\TextColumn::make('curp')
                    ->label('CURP')
                    ->searchable()
                    ->fontFamily('mono'), // Tipografía monoespaciada para mejor legibilidad

                Tables\Columns\TextColumn::make('user.email')
                    ->label('Correo Electrónico')
                    ->searchable(),

                Tables\Columns\TextColumn::make('tipo_programa')
                    ->label('Programa')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'modular' => 'Modular',
                        'global' => 'Examen Global',
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'modular' => 'info',
                        'global' => 'warning',
                    }),

                Tables\Columns\TextColumn::make('telefono_tutor')
                    ->label('Tel. Contacto/Tutor'),
            ])
            ->filters([
                // Filtro para aislar rápidamente alumnos según su modalidad de Prepa Abierta
                Tables\Filters\SelectFilter::make('tipo_programa')
                    ->label('Filtrar por Programa')
                    ->options([
                        'modular' => 'Modular',
                        'global' => 'Examen Global',
                    ])
                    ->native(false),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->visible(fn () => Auth::user()?->hasAnyRole(['super-admin', 'superadmin', 'admin'])),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->visible(fn () => Auth::user()?->hasAnyRole(['super-admin', 'superadmin', 'admin'])),
                ]),
            ]);
    }

    /**
     * Filtro dinámico de Seguridad:
     * El maestro ya no depende de un grupo, ahora solo ve a los alumnos
     * que tiene asignados de forma directa en la tabla de asignaciones.
     */
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = Auth::user();

        if (!$user) return $query;
        if ($user->hasAnyRole(['super-admin', 'superadmin', 'admin'])) return $query;

        // 👨‍🏫 Si es MAESTRO: Solo ve los alumnos vinculados a sus asesorías
        if ($user->hasAnyRole(['maestro', 'profesor'])) {
            $profesorId = $user->profesor?->id ?? 0;
            
            return $query->whereIn('id', function ($subquery) use ($profesorId) {
                $subquery->select('alumno_id')
                    ->from('asignaciones')
                    ->where('profesor_id', $profesorId);
            });
        }

        // 🎓 Si es ALUMNO: Solo ve su propia ficha técnica
        if ($user->hasRole('alumno')) {
            return $query->where('user_id', $user->id);
        }

        return $query;
    }

    public static function getRelations(): array
    {
        return [
            CalificacionsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAlumnos::route('/'),
            'create' => Pages\CreateAlumno::route('/create'),
            'edit' => Pages\EditAlumno::route('/{record}/edit'),
        ];
    }
}
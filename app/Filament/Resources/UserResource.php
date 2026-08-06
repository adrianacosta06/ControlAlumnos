<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rules\Unique;
use Illuminate\Support\Facades\Auth;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-shield-check'; // Icono de escudo de seguridad

    protected static ?string $modelLabel = 'Administrador';
    protected static ?string $pluralModelLabel = 'Administradores';
    
    protected static ?string $navigationGroup = 'Configuración';

    /**
     * Oculta por completo la sección de "Administradores" de la barra lateral 
     * si el usuario en sesión es un maestro, profesor o alumno.
     */
    public static function canViewAny(): bool
    {
        $user = Auth::user();
        
        if (!$user) {
            return false;
        }

        return $user->hasAnyRole(['super-admin', 'superadmin', 'admin']);
    }

    /**
     * Filtra la consulta para que SOLO muestre las cuentas de administradores,
     * ocultando alumnos y profesores de este recurso.
     */
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = Auth::user();

        // Si no está autenticado o no es administrador, bloqueamos el query por completo
        if (!$user || !$user->hasAnyRole(['super-admin', 'superadmin', 'admin'])) {
            return $query->whereRaw('1 = 0');
        }

        // 🔥 FILTRO: Solo trae usuarios vinculados a roles administrativos
        return $query->whereHas('roles', function (Builder $q) {
            $q->whereIn('name', ['admin', 'super-admin', 'superadmin']);
        });
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Datos del Administrador')
                    ->description('Cuentas con acceso total o parcial al panel de control')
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
                                    return $record ? $rule->ignore($record->id) : $rule;
                                }
                            )
                            ->maxLength(255),
                        Forms\Components\TextInput::make('password')
                            ->label('Contraseña')
                            ->password()
                            ->dehydrated(fn ($state) => filled($state))
                            ->required(fn (string $context): bool => $context === 'create')
                            ->maxLength(255),
                        Forms\Components\Select::make('roles')
                            ->label('Rol de Usuario')
                            ->relationship('roles', 'name', function ($query) {
                                // Mostramos solo los roles de administración, ignorando alumno y profesor
                                return $query->whereNotIn('name', ['alumno', 'profesor', 'maestro']);
                            })
                            ->preload()
                            ->required()
                            ->native(false),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nombre')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('email')
                    ->label('Correo Electrónico')
                    ->searchable(),
                Tables\Columns\TextColumn::make('roles.name')
                    ->label('Rol Asignado')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'superadmin', 'super-admin' => 'danger',
                        'admin' => 'warning',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Fecha de Registro')
                    ->dateTime()
                    ->sortable(),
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
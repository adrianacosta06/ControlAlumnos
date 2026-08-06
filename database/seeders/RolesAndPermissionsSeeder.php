<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Limpiar caché de permisos de Spatie
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 2. Crear o buscar los roles del sistema (usando firstOrCreate)
        $superAdmin = Role::firstOrCreate(['name' => 'super-admin']);
        Role::firstOrCreate(['name' => 'maestro']);
        Role::firstOrCreate(['name' => 'alumno']);

        // 3. Buscar a tu usuario "administracion" y asignarle el rol
        $user = User::where('name', 'administracion')->first();
        
        if ($user) {
            // Usamos assignRole de forma segura
            if (!$user->hasRole('super-admin')) {
                $user->assignRole($superAdmin);
            }
            $this->command->info('Rol super-admin asignado con éxito a "administracion".');
        } else {
            $this->command->warn('No se encontró al usuario "administracion". Asegúrate de haberlo creado con php artisan make:filament-user');
        }
    }
}
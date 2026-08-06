<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Nos aseguramos de que el rol 'admin' exista en la base de datos
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);

        // 2. Buscamos a tu usuario "Adrian" por su correo para asignarle el rol
        // ⚠️ Cambia 'adrian@gmail.com' por el correo real con el que inicias sesión
        $user = User::where('email', 'adri@gmail.com')->first();

        if ($user) {
            $user->assignRole($adminRole);
        }
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear el rol de admin si no existe
        $adminRole = Role::firstOrCreate(['name' => 'admin']);

        // Asignar el rol de admin a los usuarios 1 y 2
        $user1 = User::find(1);
        $user2 = User::find(2);

        if ($user1) {
            $user1->assignRole($adminRole);
            $this->command->info('Rol de admin asignado al usuario 1');
        }

        if ($user2) {
            $user2->assignRole($adminRole);
            $this->command->info('Rol de admin asignado al usuario 2');
        }

        if (!$user1 && !$user2) {
            $this->command->warn('No se encontraron usuarios con ID 1 o 2');
        }
    }
}

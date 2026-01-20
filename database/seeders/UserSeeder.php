<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear usuario administrador
        User::create([
            'usuario' => 'admin',
            'nombre' => 'Administrador',
            'apellidos' => 'Sistema',
            'email' => 'admin@ejemplo.com',
            'password' => Hash::make('12345678'),
            'rol' => 'admin',
        ]);

        // Crear usuario normal
        User::create([
            'usuario' => 'usuario1',
            'nombre' => 'Juan',
            'apellidos' => 'Pérez García',
            'email' => 'juan@ejemplo.com',
            'password' => Hash::make('12345678'),
            'rol' => 'usuario',
        ]);

        // Crear otro usuario normal
        User::create([
            'usuario' => 'maria',
            'nombre' => 'María',
            'apellidos' => 'González López',
            'email' => 'maria@ejemplo.com',
            'password' => Hash::make('12345678'),
            'rol' => 'usuario',
        ]);
    }
}
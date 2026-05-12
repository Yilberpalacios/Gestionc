<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Crear Administrador (TÚ)
        User::create([
            'name'     => 'Sharly Andres',
            'email'    => 'admin@gestionc.com',
            'password' => Hash::make('admin123'), // Esta será tu clave
            'role'     => 'Administrador',
        ]);

        // Crear un Médico de prueba
        User::create([
            'name'     => 'Dr. Carlos Martínez',
            'email'    => 'medico@gestionc.com',
            'password' => Hash::make('medico123'),
            'role'     => 'Médico',
            'specialty'=> 'Pediatría'
        ]);

        // Crear un Recepcionista de prueba
        User::create([
            'name'     => 'Lara Mena',
            'email'    => 'recepcion@gestionc.com',
            'password' => Hash::make('recepcion123'),
            'role'     => 'Recepcionista',
        ]);
    }
}
<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrador Sistema',
            'email' => 'admin@reservaspace.com',
            'telefono' => '938859291',
            'role' => 'admin',
            'estado' => 'activo',
            'password' => Hash::make('password123'),
        ]);

        User::create([
            'name' => 'Proveedor Espacios',
            'email' => 'proveedor@reservaspace.com',
            'telefono' => '987654321',
            'role' => 'proveedor',
            'estado' => 'activo',
            'password' => Hash::make('password123'),
        ]);

        User::create([
            'name' => 'Cliente Usuario',
            'email' => 'cliente@reservaspace.com',
            'telefono' => '912345678',
            'role' => 'cliente',
            'estado' => 'activo',
            'password' => Hash::make('password123'),
        ]);
    }
}

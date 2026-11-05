<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        /*
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);*/
        User::create([
            'name'=>'Administrador Sistema',
            'email'=>'admin@reservaspace.com',
            'telefono'=>'938859291',
            'role'=>'admin',
            'estado'=>'activo',
            'password'=>hash::make('passwordAdmin'),
        ])
    }
}

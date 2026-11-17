<?php

namespace Database\Factories;

use App\Models\Proveedor;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProveedorFactory extends Factory
{
    protected $model = Proveedor::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory()->create(['role' => 'proveedor', 'estado' => 'activo'])->id,
            'nombre_comercial' => fake()->company(),
            'ruc' => '20' . fake()->numerify('#########'),
            'telefono' => '9' . fake()->numerify('########'),
            'estado' => 'activo',
        ];
    }
}

<?php

namespace Database\Factories;

use App\Models\Proveedor;
use App\Models\Sede;
use Illuminate\Database\Eloquent\Factories\Factory;

class SedeFactory extends Factory
{
    protected $model = Sede::class;

    public function definition(): array
    {
        return [
            'proveedor_id' => Proveedor::factory(),
            'nombre' => 'Sede ' . fake()->streetName(),
            'direccion' => fake()->address(),
            'ciudad' => 'Huánuco',
            'estado' => 'activa',
        ];
    }
}

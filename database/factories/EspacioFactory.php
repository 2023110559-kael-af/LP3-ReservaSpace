<?php

namespace Database\Factories;

use App\Models\Espacio;
use App\Models\Sede;
use Illuminate\Database\Eloquent\Factories\Factory;

class EspacioFactory extends Factory
{
    protected $model = Espacio::class;

    public function definition(): array
    {
        $tipos = ['Deportivo', 'Empresarial', 'Eventos', 'Coworking'];

        return [
            'sede_id' => Sede::factory(),
            'nombre' => 'Espacio ' . fake()->words(2, true),
            'tipo' => fake()->randomElement($tipos),
            'capacidad' => fake()->numberBetween(10, 150),
            'precio_por_hora' => fake()->randomElement([25.00, 35.00, 50.00, 80.00, 120.00, 150.00]),
            'descripcion' => fake()->sentence(8),
            'estado' => 'disponible',
        ];
    }
}

<?php

namespace Database\Factories;

use App\Models\Espacio;
use App\Models\Resena;
use App\Models\Reserva;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Resena>
 */
class ResenaFactory extends Factory
{
    protected $model = Resena::class;

    public function definition(): array
    {
        return [
            'reserva_id' => Reserva::factory(),
            'user_id' => User::factory(),
            'espacio_id' => Espacio::factory(),
            'puntuacion' => fake()->numberBetween(3, 5),
            'comentario' => fake()->sentence(8),
            'created_at' => now(),
        ];
    }
}

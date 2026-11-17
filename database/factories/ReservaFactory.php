<?php

namespace Database\Factories;

use App\Models\Espacio;
use App\Models\Reserva;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReservaFactory extends Factory
{
    protected $model = Reserva::class;

    public function definition(): array
    {
        $horas = fake()->numberBetween(1, 4);
        $fechaInicio = Carbon::now()->addDays(fake()->numberBetween(1, 10))->setTime(fake()->numberBetween(8, 20), 0);
        $fechaFin = (clone $fechaInicio)->addHours($horas);
        $espacio = Espacio::factory()->create();

        return [
            'user_id' => User::factory()->create(['role' => 'cliente', 'estado' => 'activo'])->id,
            'espacio_id' => $espacio->id,
            'fecha_inicio' => $fechaInicio,
            'fecha_fin' => $fechaFin,
            'horas' => $horas,
            'total' => $espacio->precio_por_hora * $horas,
            'metodo_pago' => fake()->randomElement(['yape', 'transferencia', 'efectivo']),
            'comentarios' => fake()->optional()->sentence(),
            'estado' => 'confirmada',
        ];
    }
}

<?php

namespace Database\Factories;

use App\Models\Cliente;
use App\Models\Reserva;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Reserva>
 */
class ReservaFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'fecha' => now()->toDateString(),
            'total' => fake()->randomFloat(2, 50, 500),
            'cliente_id' => Cliente::factory(),
        ];
    }
}

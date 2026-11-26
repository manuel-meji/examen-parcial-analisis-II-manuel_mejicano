<?php

namespace Database\Factories;

use App\Models\ItemReserva;
use App\Models\Reserva;
use App\Models\Salida;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ItemReserva>
 */
class ItemReservaFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'cantidad_personas' => fake()->numberBetween(1, 5),
            'precio_unitario' => fake()->randomFloat(2, 20, 150),
            'reserva_id' => Reserva::factory(),
            'salida_id' => Salida::factory(),
        ];
    }
}

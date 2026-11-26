<?php

namespace Database\Factories;

use App\Models\Tour;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Tour>
 */
class TourFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => 'Tour '.fake()->words(2, true),
            'precio_por_persona' => fake()->randomFloat(2, 20, 150),
            'duracion_horas' => fake()->numberBetween(1, 8),
        ];
    }
}

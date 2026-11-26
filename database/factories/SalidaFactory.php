<?php

namespace Database\Factories;

use App\Models\Guia;
use App\Models\Salida;
use App\Models\Tour;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Salida>
 */
class SalidaFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'fecha' => fake()->dateTimeBetween('+1 day', '+2 months')->format('Y-m-d'),
            'cupos_disponibles' => fake()->numberBetween(5, 30),
            'tour_id' => Tour::factory(),
            'guia_id' => null,
        ];
    }

    public function conGuia(?Guia $guia = null): static
    {
        return $this->state(fn (array $attributes) => [
            'guia_id' => $guia ?? Guia::factory(),
        ]);
    }
}

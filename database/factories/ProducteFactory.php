<?php

namespace Database\Factories;

use App\Models\Producte;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Producte>
 */
class ProducteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nom' => fake()->name(),
            'plataforma' => fake()->randomElement(['NES', 'SNES', 'MEGADRIVE', 'GAMEBOY', 'N64', 'PLAYSTATION']),
            'preu_venda' => fake()->randomFloat(2)
        ];
    }
}

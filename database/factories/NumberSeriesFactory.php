<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\NumberSeries>
 */
class NumberSeriesFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'serie' => $this->faker->unique()->bothify('??####'),
            'year' => date('Y'),
            'current_number' => 0,
            'terms' => $this->faker->paragraph,
        ];
    }
}

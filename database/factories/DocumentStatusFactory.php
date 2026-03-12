<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\DocumentStatus>
 */
class DocumentStatusFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->word,
            'key' => $this->faker->unique()->slug(1),
            'color' => $this->faker->hexColor,
            'icon' => 'heroicon-o-check-circle',
            'is_final' => false,
            'sort_order' => 0,
        ];
    }
}

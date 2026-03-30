<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Company;
use App\Models\Family;
use App\Models\Item;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Item>
 */
class ItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'sku' => $this->faker->unique()->bothify('ITEM-####'),
            'name' => $this->faker->words(3, true),
            'type' => 'physical',
            'is_active' => true,
            'sale_price' => $this->faker->randomFloat(4, 1, 1000),
            'purchase_price' => $this->faker->randomFloat(4, 1, 800),
            'unit_id' => Unit::factory(),
            'category_id' => Category::factory(),
            'family_id' => Family::factory(),
            'attributes' => [],
        ];
    }
}

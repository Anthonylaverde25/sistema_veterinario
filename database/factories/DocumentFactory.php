<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Document>
 */
class DocumentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'company_id' => \App\Models\Company::factory(),
            'document_type_id' => \App\Models\DocumentType::factory(),
            'operation' => 'sale',
            'document_status_id' => function () {
                return \App\Models\DocumentStatus::firstOrCreate(
                    ['key' => 'draft'],
                    [
                        'name' => 'Borrador',
                        'color' => 'default',
                        'icon' => 'loader',
                        'is_final' => false,
                        'sort_order' => 10,
                    ]
                )->id;
            },
            'series' => 'A',
            'number' => $this->faker->unique()->numberBetween(1, 10000),
            'currency_id' => \App\Models\Currency::factory(),
            'exchange_rate' => 1.0,
            'subtotal' => 100,
            'tax_total' => 21,
            'total' => 121,
        ];
    }
}

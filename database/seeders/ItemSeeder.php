<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Item;
use App\Models\Company;
use App\Models\Unit;
use App\Models\Category;
use App\Models\Family;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::first();
        if (!$company) {
            return;
        }

        $unit = Unit::where('company_id', $company->id)->first();
        $category = Category::where('company_id', $company->id)->first();
        $family = Family::where('company_id', $company->id)->first();

        // Define some sample items
        $items = [
            [
                'name' => 'Laptop Gamer Pro',
                'sku' => 'LPT-001',
                'type' => 'physical',
                'sale_price' => 1500.00,
                'purchase_price' => 1200.00,
            ],
            [
                'name' => 'Ergonomic Chair',
                'sku' => 'CHR-002',
                'type' => 'physical',
                'sale_price' => 300.00,
                'purchase_price' => 150.00,
            ],
            [
                'name' => 'Consulting Service',
                'sku' => 'SRV-001',
                'type' => 'service',
                'sale_price' => 100.00,
                'purchase_price' => 0.00,
            ],
            [
                'name' => 'Wireless Mouse',
                'sku' => 'ACC-003',
                'type' => 'physical',
                'sale_price' => 25.00,
                'purchase_price' => 10.00,
            ],
            [
                'name' => 'Mechanical Keyboard',
                'sku' => 'ACC-004',
                'type' => 'physical',
                'sale_price' => 80.00,
                'purchase_price' => 40.00,
            ]
        ];

        foreach ($items as $data) {
            Item::firstOrCreate(
                ['sku' => $data['sku'], 'company_id' => $company->id],
                array_merge($data, [
                    'unit_id' => $unit?->id,
                    'category_id' => $category?->id,
                    'family_id' => $family?->id,
                    'is_active' => true,
                    'attributes' => ['color' => 'black', 'weight' => '1.5kg']
                ])
            );
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DocumentCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Ventas',
                'code' => 'SALES',
                'module' => 'commercial',
                'settings' => [
                    'affects_stock' => true,
                    'stock_direction' => 'decrement',
                    'is_financial' => true,
                    'requires_partner' => true,
                ],
            ],
            [
                'name' => 'Compras',
                'code' => 'PURCHASE',
                'module' => 'purchases',
                'settings' => [
                    'affects_stock' => true,
                    'stock_direction' => 'increment',
                    'is_financial' => true,
                    'requires_partner' => true,
                ],
            ],
            [
                'name' => 'Identidad',
                'code' => 'IDENTITY',
                'module' => 'core',
                'settings' => [
                    'affects_stock' => false,
                    'is_financial' => false,
                    'requires_partner' => false,
                ],
            ],
            [
                'name' => 'Almacén',
                'code' => 'INVENTORY',
                'module' => 'inventory',
                'settings' => [
                    'affects_stock' => true,
                    'is_financial' => false,
                    'requires_partner' => false,
                ],
            ],
            [
                'name' => 'Producción',
                'code' => 'PRODUCTION',
                'module' => 'manufacturing',
                'settings' => [
                    'affects_stock' => true,
                    'is_financial' => false,
                    'requires_partner' => false,
                ],
            ],
        ];

        foreach ($categories as $category) {
            \App\Models\DocumentCategory::create($category);
        }
    }
}

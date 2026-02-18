<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companyId = 1;

        $categories = [
            'Productos Físicos' => [
                'Electrónica',
                'Hogar',
                'Herramientas'
            ],
            'Servicios' => [
                'Consultoría',
                'Mantenimiento',
                'Instalación'
            ]
        ];

        foreach ($categories as $parentName => $children) {
            $parent = \App\Models\Category::firstOrCreate(
                ['company_id' => $companyId, 'name' => $parentName],
                ['description' => 'Categoría Raíz']
            );

            foreach ($children as $childName) {
                \App\Models\Category::firstOrCreate(
                    ['company_id' => $companyId, 'name' => $childName, 'parent_id' => $parent->id],
                    ['description' => "Subcategoría de $parentName"]
                );
            }
        }
    }
}

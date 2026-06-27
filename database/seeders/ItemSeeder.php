<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Company;
use App\Models\Family;
use App\Models\Item;
use App\Models\ItemPhysicalProfile;
use App\Models\ItemServiceProfile;
use App\Models\Unit;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::first();
        if (! $company) {
            return;
        }

        // Fetch Units
        $unitFisico = Unit::where('company_id', $company->id)->where('code', 'u')->first();
        $unitServicio = Unit::where('company_id', $company->id)->where('code', 'srv')->first();
        $unitPeso = Unit::where('company_id', $company->id)->where('code', 'kg')->first();

        // Fetch Categories
        $catComputadoras = Category::where('name', 'Computadoras')->first();
        $catPerifericos = Category::where('name', 'Periféricos')->first();
        $catSillas = Category::where('name', 'Sillas')->first();
        $catEscritorios = Category::where('name', 'Escritorios')->first();
        $catConsultoria = Category::where('name', 'Consultoría')->first();
        $catSoporte = Category::where('name', 'Soporte Técnico')->first();
        $catPapeleria = Category::where('name', 'Papelería')->first();

        $family = Family::where('company_id', $company->id)->first();

        $items = [
            // Tecnología - Computadoras
            [
                'name' => 'MacBook Pro 16 M3 Max',
                'sku' => 'MTEC-001',
                'type' => 'physical',
                'category_id' => $catComputadoras?->id,
                'unit_id' => $unitFisico?->id,
                'sale_price' => 3500.00,
                'purchase_price' => 2800.00,
                'attributes' => ['color' => 'Space Black', 'ram' => '32GB', 'storage' => '1TB'],
                'physical_profile' => [
                    'barcode' => 'APPLE-MBP-16-M3',
                    'weight' => 2.14,
                    'dimension_length' => 35.6,
                    'dimension_width' => 24.8,
                    'dimension_height' => 1.7,
                    'dimension_unit' => 'cm',
                    'is_inventoriable' => true,
                    'has_serials' => true,
                    'stock_min' => 10,
                ],
            ],
            [
                'name' => 'Dell XPS 15',
                'sku' => 'MTEC-002',
                'type' => 'physical',
                'category_id' => $catComputadoras?->id,
                'unit_id' => $unitFisico?->id,
                'sale_price' => 2200.00,
                'purchase_price' => 1800.00,
                'attributes' => ['processor' => 'i9', 'ram' => '32GB', 'gpu' => 'RTX 4060'],
                'physical_profile' => [
                    'barcode' => 'DELL-XPS-15-I9',
                    'weight' => 1.92,
                    'dimension_length' => 34.5,
                    'dimension_width' => 23.0,
                    'dimension_height' => 1.8,
                    'dimension_unit' => 'cm',
                    'is_inventoriable' => true,
                    'has_serials' => true,
                    'stock_min' => 5,
                ],
            ],

            // Tecnología - Periféricos
            [
                'name' => 'Monitor Dell UltraSharp 27 4K',
                'sku' => 'M-PER-001',
                'type' => 'physical',
                'category_id' => $catPerifericos?->id,
                'unit_id' => $unitFisico?->id,
                'sale_price' => 650.00,
                'purchase_price' => 450.00,
                'attributes' => ['resolution' => '4K', 'panel' => 'IPS Black'],
            ],
            [
                'name' => 'Teclado Mecánico Keychron Q1',
                'sku' => 'M-PER-002',
                'type' => 'physical',
                'category_id' => $catPerifericos?->id,
                'unit_id' => $unitFisico?->id,
                'sale_price' => 180.00,
                'purchase_price' => 120.00,
                'attributes' => ['switch' => 'Gateron Brown', 'layout' => 'ANSI'],
            ],
            [
                'name' => 'Mouse Logitech MX Master 3S',
                'sku' => 'M-PER-003',
                'type' => 'physical',
                'category_id' => $catPerifericos?->id,
                'unit_id' => $unitFisico?->id,
                'sale_price' => 100.00,
                'purchase_price' => 70.00,
                'attributes' => ['color' => 'Graphite', 'dpi' => '8000'],
            ],

            // Mobiliario
            [
                'name' => 'Silla Herman Miller Aeron',
                'sku' => 'MOB-001',
                'type' => 'physical',
                'category_id' => $catSillas?->id,
                'unit_id' => $unitFisico?->id,
                'sale_price' => 1400.00,
                'purchase_price' => 950.00,
                'attributes' => ['size' => 'B', 'color' => 'Carbon'],
            ],
            [
                'name' => 'Escritorio Elevable Standing Desk',
                'sku' => 'MOB-002',
                'type' => 'physical',
                'category_id' => $catEscritorios?->id,
                'unit_id' => $unitFisico?->id,
                'sale_price' => 450.00,
                'purchase_price' => 250.00,
                'attributes' => ['width' => '140cm', 'motor' => 'Dual'],
            ],

            // Servicios
            [
                'name' => 'Hora de Consultoría SAP',
                'sku' => 'SRV-SAP-001',
                'type' => 'service',
                'category_id' => $catConsultoria?->id,
                'unit_id' => $unitServicio?->id,
                'sale_price' => 150.00,
                'purchase_price' => 0.00,
                'attributes' => ['seniority' => 'Senior Consultant'],
            ],
            [
                'name' => 'Desarrollo de Feature Personalizada',
                'sku' => 'SRV-DEV-001',
                'type' => 'service',
                'category_id' => $catConsultoria?->id,
                'unit_id' => $unitServicio?->id,
                'sale_price' => 500.00,
                'purchase_price' => 0.00,
                'attributes' => ['stack' => 'Laravel + React'],
            ],
            [
                'name' => 'Mantenimiento Preventivo Servidores',
                'sku' => 'SRV-SUP-001',
                'type' => 'service',
                'category_id' => $catSoporte?->id,
                'unit_id' => $unitServicio?->id,
                'sale_price' => 200.00,
                'purchase_price' => 50.00,
                'attributes' => ['scope' => 'On-site'],
                'service_profile' => [
                    'estimated_time' => 240,
                    'req_scheduling' => true,
                ],
            ],

            // Oficina
            [
                'name' => 'Paquete de Papel Bond A4 (500 hojas)',
                'sku' => 'OFF-001',
                'type' => 'physical',
                'category_id' => $catPapeleria?->id,
                'unit_id' => $unitFisico?->id,
                'sale_price' => 5.50,
                'purchase_price' => 3.00,
                'attributes' => ['brand' => 'Navigator', 'weight' => '75g'],
                'physical_profile' => [
                    'barcode' => '7891234567890',
                    'weight' => 2.50,
                    'is_inventoriable' => true,
                    'stock_min' => 50,
                ],
            ],
        ];

        foreach ($items as $data) {
            $profileData = $data['physical_profile'] ?? $data['service_profile'] ?? null;
            unset($data['physical_profile'], $data['service_profile']);

            $item = Item::firstOrCreate(
                ['sku' => $data['sku'], 'company_id' => $company->id],
                array_merge($data, [
                    'family_id' => $family?->id,
                    'is_active' => true,
                ])
            );

            if ($profileData) {
                if ($item->type === 'physical') {
                    ItemPhysicalProfile::updateOrCreate(
                        ['item_id' => $item->id],
                        $profileData
                    );
                } elseif ($item->type === 'service') {
                    ItemServiceProfile::updateOrCreate(
                        ['item_id' => $item->id],
                        $profileData
                    );
                }
            }
        }
    }
}

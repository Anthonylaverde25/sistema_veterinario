<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Asumiendo Company ID 1
        $companyId = 1;

        // Mapeo Code -> Type Name
        $units = [
            ['code' => 'kg', 'name' => 'Kilogramo', 'type' => 'Peso'],
            ['code' => 'g', 'name' => 'Gramo', 'type' => 'Peso'],
            ['code' => 'l', 'name' => 'Litro', 'type' => 'Volumen'],
            ['code' => 'm', 'name' => 'Metro', 'type' => 'Longitud'],
            ['code' => 'cm', 'name' => 'Centímetro', 'type' => 'Longitud'],
            ['code' => 'hr', 'name' => 'Hora', 'type' => 'Tiempo'],
            ['code' => 'day', 'name' => 'Día', 'type' => 'Tiempo'],
            ['code' => 'u', 'name' => 'Unidad', 'type' => 'Unidad/Conteo'],
            ['code' => 'srv', 'name' => 'Servicio', 'type' => 'Unidad/Conteo'],
            ['code' => 'box', 'name' => 'Caja', 'type' => 'Unidad/Conteo'],
        ];

        foreach ($units as $unit) {
            $type = \App\Models\UnitType::where('name', $unit['type'])->first();

            if ($type) {
                \App\Models\Unit::firstOrCreate(
                    ['company_id' => $companyId, 'code' => $unit['code']],
                    [
                        'name' => $unit['name'],
                        'unit_type_id' => $type->id
                    ]
                );
            }
        }
    }
}

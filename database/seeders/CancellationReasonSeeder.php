<?php

namespace Database\Seeders;

use App\Models\CancellationReason;
use Illuminate\Database\Seeder;

class CancellationReasonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $reasons = [
            [
                'country_code' => 'ES',
                'code' => '01',
                'label' => 'Numero de factura',
                'reason' => 'Error en la numeracion asignada',
                'is_active' => true,
            ],
            [
                'country_code' => 'ES',
                'code' => '02',
                'label' => 'Serie de la factura',
                'reason' => 'Error en la serie asignada',
                'is_active' => true,
            ],
            [
                'country_code' => 'ES',
                'code' => '03',
                'label' => 'Fecha de expedición de la factura',
                'reason' => 'La fecha de expedición de la factura no es correcta',
                'is_active' => true,
            ],
            [
                'country_code' => 'ES',
                'code' => '04',
                'label' => 'Datos del emisor',
                'reason' => 'Error en el nombre/razon social del emisor',
                'is_active' => true,
            ],
            [
                'country_code' => 'ES',
                'code' => '05',
                'label' => 'Datos del receptor',
                'reason' => 'Error en el nombre/razon social del receptor',
                'is_active' => true,
            ],
            [
                'country_code' => 'ES',
                'code' => '06',
                'label' => 'Edintificacion fiscal del emisor',
                'reason' => 'NIF/CIF del emisor incorrecto',
                'is_active' => true,
            ],
            [
                'country_code' => 'ES',
                'code' => '07',
                'label' => 'Edintificacion fiscal del receptor',
                'reason' => 'NIF/CIF del receptor incorrecto',
                'is_active' => true,
            ],
            [
                'country_code' => 'ES',
                'code' => '08',
                'label' => 'Domicilio fiscal del emisor',
                'reason' => 'Domicilio fiscal del emisor incorrecto',
                'is_active' => true,
            ],
            [
                'country_code' => 'ES',
                'code' => '09',
                'label' => 'Domicilio fiscal del receptor',
                'reason' => 'Domicilio fiscal del receptor incorrecto',
                'is_active' => true,
            ],
        ];

        foreach ($reasons as $r) {
            CancellationReason::updateOrCreate(
                ['country_code' => $r['country_code'], 'code' => $r['code']],
                [
                    'label' => $r['label'],
                    'reason' => $r['reason'],
                    'is_active' => $r['is_active'],
                ]
            );
        }
    }
}

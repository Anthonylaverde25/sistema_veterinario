<?php

namespace Database\Seeders;

use App\Models\RectificationType;
use Illuminate\Database\Seeder;

class RectificationTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            [
                'country_code' => 'ES',
                'code' => 'R1',
                'label' => 'Error fundado en derecho y Art. 80 Uno, Dos y Seis LIVA',
                'description' => 'Aplica cuando hay errores en facturacion: datos del emisor/receptor, NIF/CIF, fecha, base imponible, tipo o cuota de IVA.',
                'is_active' => true,
            ],
            [
                'country_code' => 'ES',
                'code' => 'R2',
                'label' => 'Art. 80 Tres LIVA (Concurso de acreedores)',
                'description' => 'Modificación de la base imponible por declaración de concurso del destinatario.',
                'is_active' => true,
            ],
            [
                'country_code' => 'ES',
                'code' => 'R3',
                'label' => 'Art. 80 Cuatro LIVA (Créditos incobrables)',
                'description' => 'Modificación de la base imponible por resultar los créditos total o parcialmente incobrables.',
                'is_active' => true,
            ],
            [
                'country_code' => 'ES',
                'code' => 'R4',
                'label' => 'Resto de casos',
                'description' => 'Otros casos de rectificación no incluidos en los apartados anteriores.',
                'is_active' => true,
            ],
            [
                'country_code' => 'ES',
                'code' => 'R5',
                'label' => 'Resolución firme, mutuo acuerdo o devolución de envases',
                'description' => 'Modificación de la base imponible por devolución de mercancías, envases, etc.',
                'is_active' => true,
            ],
        ];

        foreach ($types as $t) {
            RectificationType::updateOrCreate(
                ['country_code' => $t['country_code'], 'code' => $t['code']],
                [
                    'label' => $t['label'],
                    'description' => $t['description'],
                    'is_active' => $t['is_active'],
                ]
            );
        }
    }
}

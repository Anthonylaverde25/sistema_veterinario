<?php

namespace Database\Seeders;

use App\Models\ItemReturnReason;
use Illuminate\Database\Seeder;

class ItemReturnReasonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $reasons = [
            ['name' => 'Falla técnica / Defectuoso'],
            ['name' => 'Desacuerdo comercial (estética/color/modelo)'],
            ['name' => 'Error de despacho (producto equivocado)'],
            ['name' => 'Garantía'],
            ['name' => 'Otros'],
        ];

        foreach ($reasons as $reason) {
            ItemReturnReason::firstOrCreate(
                ['name' => $reason['name']],
                ['is_active' => true]
            );
        }
    }
}

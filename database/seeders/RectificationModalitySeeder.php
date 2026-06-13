<?php

namespace Database\Seeders;

use App\Models\RectificationModality;
use Illuminate\Database\Seeder;

class RectificationModalitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $modalities = [
            [
                'country_code' => 'ES',
                'code' => 'differences',
                'label' => 'Por diferencias',
                'is_active' => true,
            ],
            [
                'country_code' => 'ES',
                'code' => 'substitution',
                'label' => 'Por sustitución',
                'is_active' => true,
            ],
        ];

        foreach ($modalities as $m) {
            RectificationModality::updateOrCreate(
                ['country_code' => $m['country_code'], 'code' => $m['code']],
                [
                    'label' => $m['label'],
                    'is_active' => $m['is_active'],
                ]
            );
        }
    }
}

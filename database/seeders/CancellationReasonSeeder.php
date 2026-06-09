<?php

namespace Database\Seeders;

use App\Models\CancellationReason;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CancellationReasonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
      $reasons = [
        ['country_code' => 'ES', 'reason' => 'Monto equivocado', 'is_active' => true],
        ['country_code' => 'ES', 'reason' => 'Numero de serie equivocado', 'is_active' => true]

      ];
      
      foreach ($reasons as $r)
      {
        CancellationReason::updateOrCreate(
          ['country_code' => $r['country_code'], 'reason' => $r['reason']],
          [
            'country_code' => $r['country_code'],
            'reason' => $r['reason'],
            'is_active' => $r['is_active']
          ]
          );
      }
    }
}

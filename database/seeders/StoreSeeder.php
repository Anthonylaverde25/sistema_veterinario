<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Store;
use Illuminate\Database\Seeder;

class StoreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = Company::all();
        $faker = \Faker\Factory::create();

        foreach ($companies as $company) {
            // Generar entre 1 y 3 stores por empresa
            $numberOfStores = rand(1, 3);

            for ($i = 0; $i < $numberOfStores; $i++) {
                Store::create([
                    'company_id' => $company->id,
                    'name' => $faker->unique()->word . ' Store ' . ($i + 1),
                    'code' => strtoupper($faker->unique()->bothify('ST-###')),
                    'is_active' => true,
                ]);
            }
        }
    }
}

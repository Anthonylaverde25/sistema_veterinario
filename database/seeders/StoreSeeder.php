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
            // Ensure settings exist so we can set default_store_id.
            $settings = $company->settings()->first();
            if (! $settings) {
                $settings = $company->settings()->create([]);
            }

            // Generar entre 1 y 3 stores por empresa
            $numberOfStores = rand(1, 3);

            if ($settings) {
                $settings->update(['max_stores' => $numberOfStores]);
            }

            for ($i = 0; $i < $numberOfStores; $i++) {
                $store = Store::create([
                    'company_id' => $company->id,
                    'name' => $faker->unique()->word.' Store '.($i + 1),
                    'code' => strtoupper($faker->unique()->bothify('ST-###')),
                    'is_active' => true,
                ]);

                // First store becomes the default unless already set.
                if ($settings->default_store_id === null) {
                    $settings->update(['default_store_id' => $store->id]);
                }

                // Crear una dirección para cada store
                $store->addresses()->create([
                    'street' => $faker->streetAddress,
                    'street_2' => $faker->secondaryAddress,
                    'city' => $faker->city,
                    'state' => $faker->state,
                    'postal_code' => $faker->postcode,
                    'country' => $faker->country,
                    'default' => true, // Asumimos que es la dirección principal del store
                ]);
            }
        }
    }
}

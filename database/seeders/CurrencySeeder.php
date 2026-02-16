<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CurrencySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $currencies = [
            ['code' => 'EUR', 'name' => 'Euro', 'symbol' => '€', 'precision' => 2],
            ['code' => 'USD', 'name' => 'US Dollar', 'symbol' => '$', 'precision' => 2],
            ['code' => 'GBP', 'name' => 'British Pound', 'symbol' => '£', 'precision' => 2],
            ['code' => 'JPY', 'name' => 'Japanese Yen', 'symbol' => '¥', 'precision' => 0],
            ['code' => 'ARS', 'name' => 'Argentine Peso', 'symbol' => '$', 'precision' => 2],
            ['code' => 'COP', 'name' => 'Colombian Peso', 'symbol' => '$', 'precision' => 2],
            ['code' => 'MXN', 'name' => 'Mexican Peso', 'symbol' => '$', 'precision' => 2],
        ];

        foreach ($currencies as $currency) {
            \App\Models\Currency::firstOrCreate(
                ['code' => $currency['code']],
                $currency
            );
        }
    }
}

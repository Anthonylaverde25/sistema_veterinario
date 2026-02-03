<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = Company::all();

        foreach ($companies as $company) {
            $defaultMethods = [
                [
                    'name' => 'Efectivo',
                    'type' => 'cash',
                    'description' => 'Pagos en efectivo / Caja chica',
                    'details' => null,
                ],
                [
                    'name' => 'Transferencia Bancaria',
                    'type' => 'bank_transfer',
                    'description' => 'Transferencia bancaria directa',
                    'details' => ['bank_name' => '', 'account_number' => ''],
                ],
                [
                    'name' => 'Tarjeta de Crédito',
                    'type' => 'credit_card',
                    'description' => 'Pagos con tarjeta de crédito',
                    'details' => null,
                ],
                [
                    'name' => 'Zelle',
                    'type' => 'zelle',
                    'description' => 'Pagos vía Zelle',
                    'details' => ['email' => ''],
                ],
            ];

            foreach ($defaultMethods as $method) {
                PaymentMethod::firstOrCreate(
                    [
                        'company_id' => $company->id,
                        'type' => $method['type'],
                    ],
                    [
                        'name' => $method['name'],
                        'description' => $method['description'],
                        'details' => $method['details'],
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}

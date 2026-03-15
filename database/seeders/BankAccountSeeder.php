<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BankAccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $company = Company::first();

        if (! $company) {
            $this->command->warn('No companies found. Skipping BankAccountSeeder.');

            return;
        }

        $bankAccounts = [
            [
                'name' => 'Banco Santander - Cuenta Corriente',
                'account_holder' => 'ERP Anthony Daniel S.A.',
                'account_number' => 'ES9121000418450200051332',
                'swift' => 'BSCHESMM',
                'created_at' => now(),
                'updated_at' => now(),
                'bankable_type' => Company::class,
                'bankable_id' => $company->id,
            ],
            [
                'name' => 'BBVA - Cuenta Empresarial',
                'account_holder' => 'ERP Anthony Daniel S.A.',
                'account_number' => 'ES7801820156081234567891',
                'swift' => 'BBVAESMM',
                'created_at' => now(),
                'updated_at' => now(),
                'bankable_type' => Company::class,
                'bankable_id' => $company->id,
            ],
            [
                'name' => 'CaixaBank - Nóminas',
                'account_holder' => 'ERP Anthony Daniel S.A.',
                'account_number' => 'ES1620809876543210987654',
                'swift' => 'CAIXESBB',
                'created_at' => now(),
                'updated_at' => now(),
                'bankable_type' => Company::class,
                'bankable_id' => $company->id,
            ],
            [
                'name' => 'Banco Sabadell - Inversiones',
                'account_holder' => 'ERP Anthony Daniel S.A.',
                'account_number' => 'ES4500811234567890123456',
                'swift' => 'BSABESBB',
                'created_at' => now(),
                'updated_at' => now(),
                'bankable_type' => Company::class,
                'bankable_id' => $company->id,
            ],
            [
                'name' => 'PayPal Business',
                'account_holder' => 'ERP Anthony Daniel',
                'account_number' => 'paypal@erpanthonydaniel.com',
                'swift' => null,
                'created_at' => now(),
                'updated_at' => now(),
                'bankable_type' => Company::class,
                'bankable_id' => $company->id,
            ],
        ];

        DB::table('bank_accounts')->insert($bankAccounts);
    }
}

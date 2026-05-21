<?php

namespace Database\Seeders;

use App\Models\CashRegister;
use App\Models\CashRegisterMovement;
use App\Models\CashRegisterSession;
use App\Models\Company;
use App\Models\PaymentMethod;
use App\Models\User;
use Illuminate\Database\Seeder;

class CashRegisterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = Company::all();

        if ($companies->isEmpty()) {
            return;
        }

        foreach ($companies as $company) {
            $register = CashRegister::updateOrCreate(
                [
                    'company_id' => $company->id,
                    'name' => 'Caja Principal',
                ],
                [
                    'status' => 'active',
                ]
            );

            $cashier = User::where('active_company_id', $company->id)->first()
                ?? User::whereHas('companies', fn ($q) => $q->where('companies.id', $company->id))->first();

            if (! $cashier) {
                continue;
            }

            $cashMethodId = PaymentMethod::where('company_id', $company->id)
                ->where('type', 'cash')
                ->value('id');

            $closedSession = CashRegisterSession::updateOrCreate(
                [
                    'cash_register_id' => $register->id,
                    'opened_at' => now()->subDays(2)->startOfDay(),
                ],
                [
                    'opened_by_id' => $cashier->id,
                    'closed_by_id' => $cashier->id,
                    'closed_at' => now()->subDays(2)->endOfDay(),
                    'opening_balance' => 1200.00,
                    'closing_balance_real' => 1685.50,
                    'status' => 'closed',
                    'notes' => 'Historical seeded session',
                ]
            );

            CashRegisterMovement::updateOrCreate(
                [
                    'cash_register_session_id' => $closedSession->id,
                    'type' => 'deposit',
                    'notes' => 'Seeded inflow from previous shift',
                ],
                [
                    'amount' => 700.00,
                    'direction' => 'in',
                    'payment_method_id' => $cashMethodId,
                    'payment_id' => null,
                    'created_by' => $cashier->id,
                ]
            );

            CashRegisterMovement::updateOrCreate(
                [
                    'cash_register_session_id' => $closedSession->id,
                    'type' => 'withdrawal',
                    'notes' => 'Seeded utility payment',
                ],
                [
                    'amount' => 214.50,
                    'direction' => 'out',
                    'payment_method_id' => $cashMethodId,
                    'payment_id' => null,
                    'created_by' => $cashier->id,
                ]
            );

            if ($company->id !== $companies->first()->id) {
                continue;
            }

            $openSession = CashRegisterSession::updateOrCreate(
                [
                    'cash_register_id' => $register->id,
                    'status' => 'open',
                ],
                [
                    'opened_by_id' => $cashier->id,
                    'closed_by_id' => null,
                    'opened_at' => now()->subHours(3),
                    'closed_at' => null,
                    'opening_balance' => 5000.00,
                    'closing_balance_real' => null,
                    'notes' => 'Active seeded session for frontend testing',
                ]
            );

            CashRegisterMovement::updateOrCreate(
                [
                    'cash_register_session_id' => $openSession->id,
                    'type' => 'deposit',
                    'notes' => 'Seeded manual deposit',
                ],
                [
                    'amount' => 1500.00,
                    'direction' => 'in',
                    'payment_method_id' => $cashMethodId,
                    'payment_id' => null,
                    'created_by' => $cashier->id,
                ]
            );

            CashRegisterMovement::updateOrCreate(
                [
                    'cash_register_session_id' => $openSession->id,
                    'type' => 'withdrawal',
                    'notes' => 'Seeded manual withdrawal',
                ],
                [
                    'amount' => 420.00,
                    'direction' => 'out',
                    'payment_method_id' => $cashMethodId,
                    'payment_id' => null,
                    'created_by' => $cashier->id,
                ]
            );
        }
    }
}

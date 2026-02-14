<?php

namespace Database\Seeders;

use App\Domain\Enums\PartnerType;
use App\Models\Company;
use App\Models\Partner;
use App\Models\PartnerRole;
use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;

class PartnerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $company = Company::first();
        if (!$company) {
            return;
        }

        $paymentMethod = PaymentMethod::where('company_id', $company->id)->first();

        // 1. PERSONA - CLIENTE
        $clientPerson = Partner::create([
            'company_id' => $company->id,
            'payment_method_id' => $paymentMethod?->id,
            'name' => 'Juan Pérez',
            'comercial_name' => null,
            'vat_number' => null,
            'cif' => '12345678A',
            'type' => PartnerType::PERSON,
            'credit_available' => true,
            'grouped_billing' => false,
        ]);

        PartnerRole::create([
            'partner_id' => $clientPerson->id,
            'role' => 'client',
            'status' => 'active',
        ]);

        $clientPerson->addresses()->create([
            'street' => 'Calle Falsa 123',
            'city' => 'Madrid',
            'country' => 'España',
            'postal_code' => '28001',
            'default' => true,
        ]);

        // 2. EMPRESA - PROVEEDOR
        $providerCompany = Partner::create([
            'company_id' => $company->id,
            'payment_method_id' => $paymentMethod?->id,
            'name' => 'Tech Solutions S.A.',
            'comercial_name' => 'TechStore',
            'vat_number' => 'ESB12345678',
            'cif' => 'B12345678',
            'type' => PartnerType::COMPANY,
            'credit_available' => false,
            'grouped_billing' => true,
        ]);

        PartnerRole::create([
            'partner_id' => $providerCompany->id,
            'role' => 'provider',
            'status' => 'active',
        ]);

        $providerCompany->addresses()->create([
            'street' => 'Av. Tecnológica 500',
            'city' => 'Barcelona',
            'country' => 'España',
            'postal_code' => '08001',
            'default' => true,
        ]);

        // 3. HIBRIDO (Cliente y Proveedor)
        $hybridPartner = Partner::create([
            'company_id' => $company->id,
            'payment_method_id' => $paymentMethod?->id,
            'name' => 'Logística Global S.L.',
            'comercial_name' => 'Logística Global',
            'vat_number' => 'ESA87654321',
            'cif' => 'A87654321',
            'type' => PartnerType::COMPANY,
            'credit_available' => true,
            'grouped_billing' => true,
        ]);

        PartnerRole::create([
            'partner_id' => $hybridPartner->id,
            'role' => 'client',
            'status' => 'active',
        ]);

        PartnerRole::create([
            'partner_id' => $hybridPartner->id,
            'role' => 'provider',
            'status' => 'suspended',
        ]);

        $hybridPartner->addresses()->create([
            'street' => 'Polígono Industrial Norte',
            'city' => 'Valencia',
            'country' => 'España',
            'postal_code' => '46001',
            'default' => true,
        ]);

        // ASIGNAR IMPUESTOS (NUEVO)
        $taxes = \App\Models\TaxRate::where('company_id', $company->id)->get();

        if ($taxes->isNotEmpty()) {
            // Juan Pérez (Cliente): Solo impuestos de Venta
            $saleTax = $taxes->random();
            $clientPerson->taxes()->attach($saleTax->id, ['type' => \App\Domain\Enums\TaxRelationType::SALE->value]);

            // Tech Solutions (Proveedor): Solo impuestos de Compra
            $purchaseTax = $taxes->random();
            $providerCompany->taxes()->attach($purchaseTax->id, ['type' => \App\Domain\Enums\TaxRelationType::PURCHASE->value]);

            // Logística Global (Híbrido): Ambos
            $hybridPartner->taxes()->attach($taxes->random()->id, ['type' => \App\Domain\Enums\TaxRelationType::SALE->value]);
            $hybridPartner->taxes()->attach($taxes->random()->id, ['type' => \App\Domain\Enums\TaxRelationType::PURCHASE->value]);
        }
    }
}

<?php

namespace Tests\Feature\Partner;

use App\Enums\TaxOperation;
use App\Models\Company;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreatePartnerTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_partner(): void
    {
        // 1. Setup
        $company = Company::create(['name' => 'Test Company']);
        $role = Role::create([
            'name' => 'Admin',
            'code' => 'admin',
            'is_active' => true,
        ]);

        $user = User::factory()->create([
            'role_id' => $role->id,
            'active_company_id' => $company->id,
        ]);

        $user->companies()->attach($company->id);

        // 2. Act
        $partnerData = [
            'name' => 'John Doe',
            'comercial_name' => 'JD Partners',
            'vat_number' => 'ES12345678A',
            'cif' => 'B12345678',
            'role' => 'supplier',
            'type' => 'company',
            'address' => [
                [
                    'street' => 'Main St 123',
                    'city' => 'Barcelona',
                    'postal_code' => '08001',
                    'country' => 'Spain',
                    'default' => true,
                ],
            ],
            'contact' => [
                [
                    'email' => 'john@example.com',
                    'phone' => '+34600123456',
                    'default' => true,
                ],
            ],
            'bank_accounts' => [
                [
                    'name' => 'Bank Name',
                    'account_holder' => 'Jane Doe',
                    'account_number' => 'ES12345678901234567890',
                    'swift' => 'BANKESMM',
                    'default' => true,
                ],
            ],
        ];

        $response = $this->actingAs($user)
            ->postJson('/api/partners', $partnerData);

        // 3. Assert
        $response->assertStatus(201);
        $response->assertJsonPath('partner.name', 'John Doe');

        $this->assertDatabaseHas('partners', [
            'name' => 'John Doe',
            'company_id' => $company->id,
        ]);

        $this->assertDatabaseHas('partner_roles', [
            'role' => 'supplier',
        ]);

        $this->assertDatabaseHas('addresses', [
            'street' => 'Main St 123',
            'city' => 'Barcelona',
            'addressable_type' => 'App\Models\Partner',
        ]);

        $this->assertDatabaseHas('contacts', [
            'email' => 'john@example.com',
            'contactable_type' => 'App\Models\Partner',
        ]);

        $this->assertDatabaseHas('bank_accounts', [
            'account_number' => 'ES12345678901234567890',
            'bankable_type' => 'App\Models\Partner',
        ]);
    }

    public function test_can_create_partner_with_client_supplier_role(): void
    {
        // 1. Setup
        $company = Company::create(['name' => 'Test Company']);
        $role = Role::create([
            'name' => 'Admin',
            'code' => 'admin',
            'is_active' => true,
        ]);

        $user = User::factory()->create([
            'role_id' => $role->id,
            'active_company_id' => $company->id,
        ]);

        $user->companies()->attach($company->id);

        // 2. Act
        $partnerData = [
            'name' => 'Jane Doe',
            'role' => 'client_supplier',
            'type' => 'company',
            'company_id' => $company->id,
        ];

        $response = $this->actingAs($user)
            ->postJson('/api/partners', $partnerData);

        // 3. Assert
        $response->assertStatus(201);

        $this->assertDatabaseHas('partner_roles', [
            'role' => 'client',
        ]);

        $this->assertDatabaseHas('partner_roles', [
            'role' => 'supplier',
        ]);
    }

    public function test_can_retrieve_partner_with_bank_accounts(): void
    {
        // 1. Setup
        $company = Company::create(['name' => 'Test Company']);
        $role = Role::create(['name' => 'Admin', 'code' => 'admin', 'is_active' => true]);
        $user = User::factory()->create(['role_id' => $role->id, 'active_company_id' => $company->id]);
        $user->companies()->attach($company->id);

        $partner = \App\Models\Partner::create([
            'company_id' => $company->id,
            'name' => 'Partner With Bank',
            'payment_method_id' => null,
        ]);

        $partner->bankAccounts()->create([
            'name' => 'My Bank',
            'account_holder' => 'Me',
            'account_number' => 'ES123',
            'swift' => 'SWIFT123',
            'default' => true,
        ]);

        // 2. Act
        $response = $this->actingAs($user)->getJson("/api/partners/{$partner->id}");

        // 3. Assert
        $response->assertStatus(200)
            ->assertJsonPath('partner.name', 'Partner With Bank')
            ->assertJsonPath('partner.bank_accounts.0.name', 'My Bank')
            ->assertJsonPath('partner.bank_accounts.0.account_number', 'ES123');
    }

    public function test_can_add_bank_account_on_update(): void
    {
        // 1. Setup
        $company = Company::create(['name' => 'Test Company']);
        $role = Role::create(['name' => 'Admin', 'code' => 'admin', 'is_active' => true]);
        $user = User::factory()->create(['role_id' => $role->id, 'active_company_id' => $company->id]);
        $user->companies()->attach($company->id);

        $partner = \App\Models\Partner::create([
            'company_id' => $company->id,
            'name' => 'Original Partner',
        ]);

        // Create initial bank account
        $initialBank = $partner->bankAccounts()->create([
            'name' => 'Initial Bank',
            'account_holder' => 'Holder',
            'account_number' => 'INIT123',
            'swift' => 'SWIFT1',
            'default' => true,
        ]);

        // 2. Act - Update adding a new bank account
        $updateData = [
            'name' => 'Updated Partner',
            'bank_accounts' => [
                [
                    'id' => $initialBank->id,
                    'name' => 'Updated Initial Bank', // Updating existing
                ],
                [
                    'name' => 'New Bank', // Creating new
                    'account_holder' => 'Holder 2',
                    'account_number' => 'NEW456',
                    'swift' => 'SWIFT2',
                    'default' => false,
                ],
            ],
        ];

        $response = $this->actingAs($user)->putJson("/api/partners/{$partner->id}", $updateData);

        // 3. Assert
        $response->assertStatus(200);

        // Reload partner
        $partner->refresh();

        $this->assertEquals('Updated Partner', $partner->name);
        $this->assertCount(2, $partner->bankAccounts);

        $this->assertDatabaseHas('bank_accounts', [
            'id' => $initialBank->id,
            'name' => 'Updated Initial Bank',
        ]);

        $this->assertDatabaseHas('bank_accounts', [
            'name' => 'New Bank',
            'account_number' => 'NEW456',
            'bankable_id' => $partner->id,
            'bankable_type' => 'App\Models\Partner',
        ]);
    }

    public function test_can_delete_bank_account_on_update(): void
    {
        // 1. Setup
        $company = Company::create(['name' => 'Test Company']);
        $role = Role::create(['name' => 'Admin', 'code' => 'admin', 'is_active' => true]);
        $user = User::factory()->create(['role_id' => $role->id, 'active_company_id' => $company->id]);
        $user->companies()->attach($company->id);

        $partner = \App\Models\Partner::create([
            'company_id' => $company->id,
            'name' => 'Partner To Delete Bank',
        ]);

        // Create two bank accounts
        $bank1 = $partner->bankAccounts()->create([
            'name' => 'Bank 1',
            'account_holder' => 'Holder 1',
            'account_number' => 'ACC1',
        ]);
        $bank2 = $partner->bankAccounts()->create([
            'name' => 'Bank 2',
            'account_holder' => 'Holder 2',
            'account_number' => 'ACC2',
        ]);

        // 2. Act - Update sending only Bank 1
        $updateData = [
            'name' => 'Updated Partner',
            'bank_accounts' => [
                [
                    'id' => $bank1->id,
                    'name' => 'Bank 1 Updated',
                    'account_number' => 'ACC1',
                ],
            ],
        ];

        $response = $this->actingAs($user)->putJson("/api/partners/{$partner->id}", $updateData);

        // 3. Assert
        $response->assertStatus(200);

        $partner->refresh();
        $this->assertCount(1, $partner->bankAccounts);

        $this->assertDatabaseHas('bank_accounts', ['id' => $bank1->id, 'name' => 'Bank 1 Updated']);
        $this->assertDatabaseMissing('bank_accounts', ['id' => $bank2->id]);
    }

    public function test_can_retrieve_partners_with_roles(): void
    {
        // 1. Setup
        $company = Company::create(['name' => 'Test Company']);
        $role = Role::create(['name' => 'Admin', 'code' => 'admin', 'is_active' => true]);
        $user = User::factory()->create(['role_id' => $role->id, 'active_company_id' => $company->id]);
        $user->companies()->attach($company->id);

        $partner = \App\Models\Partner::create([
            'company_id' => $company->id,
            'name' => 'Partner With Roles',
        ]);

        $partner->roles()->create(['role' => 'client', 'status' => 'active']);

        // 2. Act
        $response = $this->actingAs($user)->getJson('/api/partners');

        // 3. Assert
        $response->assertStatus(200)
            ->assertJsonPath('partners.0.name', 'Partner With Roles')
            ->assertJsonPath('partners.0.roles.0.role', 'client');
    }

    public function test_can_create_partner_with_taxes(): void
    {
        // 1. Setup
        $company = Company::create(['name' => 'Test Company']);
        $role = Role::create(['name' => 'Admin', 'code' => 'admin', 'is_active' => true]);
        $user = User::factory()->create(['role_id' => $role->id, 'active_company_id' => $company->id]);
        $user->companies()->attach($company->id);

        // Create Tax Types and Rates
        $taxType = \App\Models\TaxType::create([
            'company_id' => $company->id,
            'name' => 'IVA',
            'code' => 'vat',
            'description' => 'Impuesto al Valor Agregado',
            'is_active' => true,
            'operation' => TaxOperation::ADD,
        ]);

        $saleTax = \App\Models\TaxRate::create([
            'company_id' => $company->id,
            'tax_type_id' => $taxType->id,
            'name' => 'IVA 21%',
            'percentage' => 21.00,
        ]);

        $purchaseTax = \App\Models\TaxRate::create([
            'company_id' => $company->id,
            'tax_type_id' => $taxType->id,
            'name' => 'IVA 10%',
            'percentage' => 10.00,
        ]);

        // 2. Act
        $partnerData = [
            'name' => 'Partner With taxes',
            'role' => 'client',
            'sale_tax_ids' => [$saleTax->id],
            'purchase_tax_ids' => [$purchaseTax->id],
        ];

        $response = $this->actingAs($user)
            ->postJson('/api/partners', $partnerData);

        // 3. Assert
        $response->assertStatus(201);

        $partner = \App\Models\Partner::where('name', 'Partner With taxes')->first();
        $this->assertNotNull($partner);

        $this->assertDatabaseHas('partner_tax_rates', [
            'partner_id' => $partner->id,
            'tax_rate_id' => $saleTax->id,
            'type' => \App\Domain\Enums\TaxRelationType::SALE->value,
        ]);

        $this->assertDatabaseHas('partner_tax_rates', [
            'partner_id' => $partner->id,
            'tax_rate_id' => $purchaseTax->id,
            'type' => \App\Domain\Enums\TaxRelationType::PURCHASE->value,
        ]);

        // Assert JSON response structure
        $response->assertJsonPath('partner.sale_taxes.0.id', $saleTax->id);
        $response->assertJsonPath('partner.purchase_taxes.0.id', $purchaseTax->id);
    }

    public function test_can_update_partner_taxes(): void
    {
        // 1. Setup
        $company = Company::create(['name' => 'Test Company']);
        $role = Role::create(['name' => 'Admin', 'code' => 'admin', 'is_active' => true]);
        $user = User::factory()->create(['role_id' => $role->id, 'active_company_id' => $company->id]);
        $user->companies()->attach($company->id);

        // Create Tax Types and Rates
        $taxType = \App\Models\TaxType::create([
            'company_id' => $company->id,
            'name' => 'IVA',
            'code' => 'vat',
            'description' => 'Impuesto al Valor Agregado',
            'is_active' => true,
            'operation' => \App\Enums\TaxOperation::ADD,
        ]);

        $saleTax1 = \App\Models\TaxRate::create(['company_id' => $company->id, 'tax_type_id' => $taxType->id, 'name' => 'IVA 21%', 'percentage' => 21.00]);
        $saleTax2 = \App\Models\TaxRate::create(['company_id' => $company->id, 'tax_type_id' => $taxType->id, 'name' => 'IVA 10%', 'percentage' => 10.00]);
        $purchaseTax = \App\Models\TaxRate::create(['company_id' => $company->id, 'tax_type_id' => $taxType->id, 'name' => 'IRPF 15%', 'percentage' => 15.00]);

        $partner = \App\Models\Partner::create([
            'company_id' => $company->id,
            'name' => 'Partner To Update Taxes',
        ]);

        // Attach initial taxes
        $partner->taxes()->attach($saleTax1->id, ['type' => \App\Domain\Enums\TaxRelationType::SALE->value]);

        // 2. Act - Update changing taxes
        $updateData = [
            'name' => 'Partner Updated Taxes',
            'sale_tax_ids' => [$saleTax2->id], // Change from Tax1 to Tax2
            'purchase_tax_ids' => [$purchaseTax->id], // Add Purchase Tax
        ];

        $response = $this->actingAs($user)
            ->putJson("/api/partners/{$partner->id}", $updateData);

        // 3. Assert
        $response->assertStatus(200);

        // Verify Database
        // Should have Tax2 as Sale
        $this->assertDatabaseHas('partner_tax_rates', [
            'partner_id' => $partner->id,
            'tax_rate_id' => $saleTax2->id,
            'type' => \App\Domain\Enums\TaxRelationType::SALE->value,
        ]);

        // Should NOT have Tax1 as Sale anymore
        $this->assertDatabaseMissing('partner_tax_rates', [
            'partner_id' => $partner->id,
            'tax_rate_id' => $saleTax1->id,
            'type' => \App\Domain\Enums\TaxRelationType::SALE->value,
        ]);

        // Should have Purchase Tax
        $this->assertDatabaseHas('partner_tax_rates', [
            'partner_id' => $partner->id,
            'tax_rate_id' => $purchaseTax->id,
            'type' => \App\Domain\Enums\TaxRelationType::PURCHASE->value,
        ]);

        // Verify Response
        $response->assertJsonPath('partner.sale_taxes.0.id', $saleTax2->id);
        $response->assertJsonPath('partner.purchase_taxes.0.id', $purchaseTax->id);
    }

    public function test_can_retrieve_partners_with_taxes(): void
    {
        // 1. Setup
        $company = Company::create(['name' => 'Test Company']);
        $role = Role::create(['name' => 'Admin', 'code' => 'admin', 'is_active' => true]);
        $user = User::factory()->create(['role_id' => $role->id, 'active_company_id' => $company->id]);
        $user->companies()->attach($company->id);

        // Create Tax Types and Rates
        $taxType = \App\Models\TaxType::create([
            'company_id' => $company->id,
            'name' => 'IVA',
            'code' => 'vat',
            'description' => 'Impuesto al Valor Agregado',
            'is_active' => true,
            'operation' => \App\Enums\TaxOperation::ADD,
        ]);

        $saleTax = \App\Models\TaxRate::create(['company_id' => $company->id, 'tax_type_id' => $taxType->id, 'name' => 'IVA 21%', 'percentage' => 21.00]);

        $partner = \App\Models\Partner::create([
            'company_id' => $company->id,
            'name' => 'Partner With Taxes',
        ]);

        $partner->taxes()->attach($saleTax->id, ['type' => \App\Domain\Enums\TaxRelationType::SALE->value]);

        // 2. Act
        $response = $this->actingAs($user)->getJson('/api/partners');

        // 3. Assert
        $response->assertStatus(200);

        // Find the partner in the response array
        $partners = $response->json('partners');
        $foundPartner = collect($partners)->firstWhere('name', 'Partner With Taxes');

        $this->assertNotNull($foundPartner);
        $this->assertEquals($saleTax->id, $foundPartner['sale_taxes'][0]['id']);
    }

    public function test_can_create_partner_with_coordinates(): void
    {
        // 1. Setup
        $company = Company::create(['name' => 'Test Company']);
        $role = Role::create([
            'name' => 'Admin',
            'code' => 'admin',
            'is_active' => true,
        ]);

        $user = User::factory()->create([
            'role_id' => $role->id,
            'active_company_id' => $company->id,
        ]);

        $user->companies()->attach($company->id);

        // 2. Act
        $partnerData = [
            'name' => 'Jane Coordinates',
            'role' => 'client',
            'type' => 'company',
            'address' => [
                [
                    'street' => 'Coordinate St 456',
                    'city' => 'Barcelona',
                    'postal_code' => '08001',
                    'country' => 'Spain',
                    'default' => true,
                    'latitude' => 41.3851,
                    'longitude' => 2.1734,
                ],
            ],
        ];

        $response = $this->actingAs($user)
            ->postJson('/api/partners', $partnerData);

        // 3. Assert
        $response->assertStatus(201);
        $response->assertJsonPath('partner.name', 'Jane Coordinates');

        // Check if DB contains the coordinates
        $this->assertDatabaseHas('addresses', [
            'street' => 'Coordinate St 456',
            'latitude' => 41.3851,
            'longitude' => 2.1734,
        ]);

        // Verify response contains coordinates
        $response->assertJsonPath('partner.address.0.latitude', 41.3851);
        $response->assertJsonPath('partner.address.0.longitude', 2.1734);
    }

    public function test_can_create_partner_and_autoset_coordinates_from_nominatim(): void
    {
        // 1. Setup
        $company = Company::create(['name' => 'Test Company']);
        $role = Role::create([
            'name' => 'Admin',
            'code' => 'admin',
            'is_active' => true,
        ]);

        $user = User::factory()->create([
            'role_id' => $role->id,
            'active_company_id' => $company->id,
        ]);

        $user->companies()->attach($company->id);

        // 2. Act
        $partnerData = [
            'name' => 'Jane Nominatim',
            'role' => 'client',
            'type' => 'company',
            'address' => [
                [
                    'street' => 'calle don bosco 57',
                    'city' => 'bernal',
                    'county' => 'Quilmes',
                    'state' => 'Buenos Aires',
                    'country' => 'Argentina',
                    'default' => true,
                ],
            ],
        ];

        $response = $this->actingAs($user)
            ->postJson('/api/partners', $partnerData);

        // 3. Assert
        $response->assertStatus(201);
        $response->assertJsonPath('partner.name', 'Jane Nominatim');

        // Check if DB contains the geocoded coordinates (from don bosco, bernal)
        $this->assertDatabaseHas('addresses', [
            'street' => 'calle don bosco 57',
            'city' => 'bernal',
            'county' => 'Quilmes',
            'latitude' => -34.71866290,
            'longitude' => -58.29068130,
        ]);
    }
}

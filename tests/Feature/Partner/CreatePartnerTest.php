<?php

namespace Tests\Feature\Partner;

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
            'is_active' => true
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
                    'default' => true
                ]
            ],
            'contact' => [
                [
                    'email' => 'john@example.com',
                    'phone' => '+34600123456',
                    'default' => true
                ]
            ],
            'bank_accounts' => [
                [
                    'name' => 'Bank Name',
                    'account_holder' => 'Jane Doe',
                    'account_number' => 'ES12345678901234567890',
                    'swift' => 'BANKESMM',
                    'default' => true
                ]
            ]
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
            'is_active' => true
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
            'company_id' => $company->id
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
            'payment_method_id' => null
        ]);

        $partner->bankAccounts()->create([
            'name' => 'My Bank',
            'account_holder' => 'Me',
            'account_number' => 'ES123',
            'swift' => 'SWIFT123',
            'default' => true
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
            'default' => true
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
                    'default' => false
                ]
            ]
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
            'bankable_type' => 'App\Models\Partner'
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
                ]
            ]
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
}

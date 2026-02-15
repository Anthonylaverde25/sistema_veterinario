<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Partner;
use App\Models\Contact;
use App\Models\BankAccount;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseConstraintsTest extends TestCase
{
    use RefreshDatabase;

    private Company $company;

    protected function setUp(): void
    {
        parent::setUp();
        $this->company = Company::create(['name' => 'Test Company']);
    }

    public function test_cannot_create_duplicate_partner_cif_in_same_company(): void
    {
        // 1. Create first partner
        Partner::create([
            'company_id' => $this->company->id,
            'name' => 'Partner 1',
            'cif' => 'CIF12345',
            'type' => 'company'
        ]);

        // 2. Expect exception when creating second partner with same CIF in same company
        $this->expectException(QueryException::class);

        Partner::create([
            'company_id' => $this->company->id,
            'name' => 'Partner 2',
            'cif' => 'CIF12345', // Duplicate
            'type' => 'company'
        ]);
    }

    public function test_can_create_same_cif_in_different_companies(): void
    {
        $company2 = Company::create(['name' => 'Other Company']);

        // 1. Create first partner
        Partner::create([
            'company_id' => $this->company->id,
            'name' => 'Partner 1',
            'cif' => 'CIF12345',
            'type' => 'company'
        ]);

        // 2. Should NOT throw exception
        $partner2 = Partner::create([
            'company_id' => $company2->id,
            'name' => 'Partner 2',
            'cif' => 'CIF12345', // Same CIF, different company
            'type' => 'company'
        ]);

        $this->assertDatabaseHas('partners', ['id' => $partner2->id]);
    }

    public function test_cannot_create_duplicate_partner_vat_in_same_company(): void
    {
        Partner::create([
            'company_id' => $this->company->id,
            'name' => 'Partner 1',
            'vat_number' => 'VAT123',
            'type' => 'company'
        ]);

        $this->expectException(QueryException::class);

        Partner::create([
            'company_id' => $this->company->id,
            'name' => 'Partner 2',
            'vat_number' => 'VAT123', // Duplicate
            'type' => 'company'
        ]);
    }

    public function test_cannot_create_duplicate_company_cif(): void
    {
        Company::create(['name' => 'Company A', 'cif' => 'GLOBAL_CIF']);

        $this->expectException(QueryException::class);

        Company::create(['name' => 'Company B', 'cif' => 'GLOBAL_CIF']);
    }

    public function test_cannot_create_duplicate_contact_email_for_same_person(): void
    {
        $partner = Partner::create([
            'company_id' => $this->company->id,
            'name' => 'Partner Contact Test',
            'type' => 'person'
        ]);

        // 1. Create first contact
        $partner->contacts()->create([
            'email' => 'duplicate@example.com',
            'phone' => '111111'
        ]);

        // 2. Expect exception
        $this->expectException(QueryException::class);

        // Try to add same email to same partner
        $partner->contacts()->create([
            'email' => 'duplicate@example.com',
            'phone' => '222222'
        ]);
    }

    public function test_can_use_same_email_for_different_entities(): void
    {
        $partner1 = Partner::create(['company_id' => $this->company->id, 'name' => 'P1', 'type' => 'person']);
        $partner2 = Partner::create(['company_id' => $this->company->id, 'name' => 'P2', 'type' => 'person']);

        $partner1->contacts()->create(['email' => 'shared@example.com']);

        // Should succeed
        $contact2 = $partner2->contacts()->create(['email' => 'shared@example.com']);

        $this->assertDatabaseHas('contacts', ['id' => $contact2->id]);
    }

    public function test_cannot_create_duplicate_bank_account_for_same_entity(): void
    {
        $partner = Partner::create([
            'company_id' => $this->company->id,
            'name' => 'Partner Bank Test',
            'type' => 'person'
        ]);

        $partner->bankAccounts()->create([
            'account_number' => 'ES0000',
            'name' => 'Bank 1',
            'account_holder' => 'Holder'
        ]);

        $this->expectException(QueryException::class);

        $partner->bankAccounts()->create([
            'account_number' => 'ES0000', // Duplicate
            'name' => 'Bank 2',
            'account_holder' => 'Holder'
        ]);
    }
}

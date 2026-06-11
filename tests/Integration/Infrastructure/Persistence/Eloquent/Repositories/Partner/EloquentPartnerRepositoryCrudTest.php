<?php

namespace Tests\Integration\Infrastructure\Persistence\Eloquent\Repositories\Partner;

use App\Domain\Entities\Partner\DTOs\CreatePartnerData;
use App\Domain\Entities\Partner\DTOs\UpdatePartnerData;
use App\Infrastructure\Persistence\Eloquent\Repositories\Partner\EloquentPartnerRepositoryCrud;
use App\Models\Company;
use App\Models\Partner as EloquentPartner;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EloquentPartnerRepositoryCrudTest extends TestCase
{
    use RefreshDatabase;

    private EloquentPartnerRepositoryCrud $repository;

    private Company $company;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repository = new EloquentPartnerRepositoryCrud;
        $this->company = Company::create(['name' => 'Test Company']);
    }

    public function test_create_partner_successfully_with_relations(): void
    {
        $data = new CreatePartnerData(
            company_id: $this->company->id,
            name: 'Test Partner',
            comercial_name: 'TP Ltd',
            vat_number: '12345678A',
            cif: 'B12345678',
            payment_method_id: null,
            roles: ['client'],
            addresses: [['street' => 'Street 1', 'city' => 'City', 'country' => 'Country']],
            contacts: [['email' => 'test@example.com', 'phone' => '123456789']],
            // Valid bank account data with all required fields
            bankAccounts: [
                ['account_number' => 'ES123', 'name' => 'Test Bank', 'account_holder' => 'Holder Name'],
            ]
        );

        $partner = $this->repository->create(\App\Domain\Entities\Partner\Partner::create($data));

        $this->assertDatabaseHas('partners', ['name' => 'Test Partner']);
        $this->assertDatabaseHas('partner_roles', ['role' => 'client']);
        $this->assertDatabaseHas('addresses', ['street' => 'Street 1']);
        $this->assertDatabaseHas('contacts', ['email' => 'test@example.com']);
        $this->assertDatabaseHas('bank_accounts', ['account_number' => 'ES123']);

        // Use getters
        $this->assertEquals('Test Partner', $partner->getName());
        $this->assertCount(1, $partner->getAddresses());
    }

    public function test_create_transaction_rolls_back_on_failure(): void
    {
        try {
            $data = new CreatePartnerData(
                company_id: $this->company->id,
                name: 'Rollback Partner',
                comercial_name: null,
                vat_number: null,
                cif: null,
                payment_method_id: null,
                // Valid address
                addresses: [['street' => 'Valid St']],
                // Invalid bank account: Missing required 'name' and 'account_holder'
                // This will cause a QueryException inside the transaction
                bankAccounts: [['account_number' => 'FAIL123']]
            );

            $this->repository->create(\App\Domain\Entities\Partner\Partner::create($data));
        } catch (\Exception $e) {
            // Context: Expected exception due to database constraint violation
        }

        // Assert partner was NOT created due to rollback
        $this->assertDatabaseMissing('partners', ['name' => 'Rollback Partner']);
        // Assert address was NOT created
        $this->assertDatabaseMissing('addresses', ['street' => 'Valid St']);
    }

    public function test_update_syncs_relations_correctly(): void
    {
        // 1. Setup - Create Partner with initial bank account
        $initialData = new CreatePartnerData(
            company_id: $this->company->id,
            name: 'Update Partner',
            comercial_name: null,
            vat_number: null,
            cif: null,
            payment_method_id: null,
            bankAccounts: [['account_number' => 'OLD123', 'name' => 'Old Bank', 'account_holder' => 'Old Holder']]
        );
        $partnerDomain = $this->repository->create(\App\Domain\Entities\Partner\Partner::create($initialData));
        $eloquentPartner = EloquentPartner::find($partnerDomain->getId()); // Refresh for IDs
        $oldBankId = $eloquentPartner->bankAccounts->first()->id;

        // 2. Act - Update: Modify existing, Add new
        $updateData = new UpdatePartnerData(
            name: 'Updated Name',
            comercial_name: null,
            vat_number: null,
            cif: null,
            payment_method_id: null,
            bankAccounts: [
                ['id' => $oldBankId, 'account_number' => 'UPDATED123', 'name' => 'Updated Bank', 'account_holder' => 'Old Holder'], // Update
                ['account_number' => 'NEW456', 'name' => 'New Bank', 'account_holder' => 'New Holder'], // Create
            ]
        );

        $updatedEntity = $partnerDomain->updateFrom($updateData);
        $this->repository->update($updatedEntity);

        // 3. Assert
        $this->assertDatabaseHas('partners', ['name' => 'Updated Name']);

        // Check Update
        $this->assertDatabaseHas('bank_accounts', [
            'id' => $oldBankId,
            'account_number' => 'UPDATED123',
        ]);

        // Check Creation
        $this->assertDatabaseHas('bank_accounts', [
            'account_number' => 'NEW456',
        ]);

        $this->assertCount(2, $eloquentPartner->refresh()->bankAccounts);
    }

    public function test_update_deletes_missing_relations(): void
    {
        // 1. Setup
        $initialData = new CreatePartnerData(
            company_id: $this->company->id,
            name: 'Delete Rel Partner',
            comercial_name: null,
            vat_number: null,
            cif: null,
            payment_method_id: null,
            bankAccounts: [
                ['account_number' => 'KEEP', 'name' => 'Keep', 'account_holder' => 'Keep'],
                ['account_number' => 'DELETE', 'name' => 'Delete', 'account_holder' => 'Delete'],
            ]
        );
        $partnerDomain = $this->repository->create(\App\Domain\Entities\Partner\Partner::create($initialData));
        $eloquentPartner = EloquentPartner::find($partnerDomain->getId());

        $keepId = $eloquentPartner->bankAccounts->where('account_number', 'KEEP')->first()->id;
        $deleteId = $eloquentPartner->bankAccounts->where('account_number', 'DELETE')->first()->id;

        // 2. Act - Send only the one to keep
        $updateData = new UpdatePartnerData(
            name: 'Delete Rel Partner',
            comercial_name: null,
            vat_number: null,
            cif: null,
            payment_method_id: null,
            bankAccounts: [
                ['id' => $keepId, 'account_number' => 'KEEP', 'name' => 'Keep', 'account_holder' => 'Keep'],
            ]
        );

        $updatedEntity = $partnerDomain->updateFrom($updateData);
        $this->repository->update($updatedEntity);

        // 3. Assert
        $this->assertDatabaseHas('bank_accounts', ['id' => $keepId]);
        $this->assertDatabaseMissing('bank_accounts', ['id' => $deleteId]);
    }
}

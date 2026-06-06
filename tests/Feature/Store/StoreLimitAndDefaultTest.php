<?php

namespace Tests\Feature\Store;

use App\Application\Stores\UseCases\CreateStoreUseCase;
use App\Domain\Entities\Stores\DTOs\CreateStoreData;
use App\Models\Company;
use App\Models\CompanySetting;
use App\Models\Store as EloquentStore;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoreLimitAndDefaultTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Company $company;

    protected function setUp(): void
    {
        parent::setUp();

        $this->company = Company::factory()->create([
            'name' => 'Test Company',
        ]);

        $this->user = User::factory()->create([
            'active_company_id' => $this->company->id,
        ]);

        // Autenticar al usuario para el contexto del test
        $this->actingAs($this->user);

        // Asegurarse de tener configurado settings para la compañía
        CompanySetting::create([
            'company_id' => $this->company->id,
            'max_users' => 5,
            'max_stores' => 1,
            'timezone' => 'America/Argentina/Buenos_Aires',
        ]);
    }

    public function test_it_sets_default_store_id_automatically_on_first_store_creation()
    {
        $useCase = app(CreateStoreUseCase::class);

        $data = new CreateStoreData(
            companyId: $this->company->id,
            name: 'First Store',
            code: 'ST-001',
            isActive: true,
            address: []
        );

        $store = $useCase($data);

        $this->assertDatabaseHas('stores', [
            'id' => $store->getId(),
            'name' => 'First Store',
        ]);

        $settings = CompanySetting::where('company_id', $this->company->id)->first();
        $this->assertEquals($store->getId(), $settings->default_store_id);
    }

    public function test_it_prevents_creating_more_stores_than_max_stores_limit()
    {
        $useCase = app(CreateStoreUseCase::class);

        // Crear el primero (límite es 1)
        $data1 = new CreateStoreData(
            companyId: $this->company->id,
            name: 'First Store',
            code: 'ST-001',
            isActive: true,
            address: []
        );
        $useCase($data1);

        // Intentar crear el segundo (debería lanzar excepción)
        $data2 = new CreateStoreData(
            companyId: $this->company->id,
            name: 'Second Store',
            code: 'ST-002',
            isActive: true,
            address: []
        );

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Store limit exceeded for this company settings.');

        $useCase($data2);
    }

    public function test_it_reassigns_default_store_id_on_deletion_if_only_one_store_remains()
    {
        // Aumentar límite a 2
        CompanySetting::where('company_id', $this->company->id)->update(['max_stores' => 2]);

        $useCase = app(CreateStoreUseCase::class);

        $store1 = $useCase(new CreateStoreData(
            companyId: $this->company->id,
            name: 'Store 1',
            code: 'ST-001',
            isActive: true,
            address: []
        ));

        $store2 = $useCase(new CreateStoreData(
            companyId: $this->company->id,
            name: 'Store 2',
            code: 'ST-002',
            isActive: true,
            address: []
        ));

        // Establecer store 1 como default manualmente para el test
        $settings = CompanySetting::where('company_id', $this->company->id)->first();
        $settings->update(['default_store_id' => $store1->getId()]);

        // Borrar el default (store 1)
        $repository = app(\App\Domain\Interfaces\Stores\StoreRepositoryInterface::class);
        $deleted = $repository->destroy($store1->getId());

        $this->assertTrue($deleted);
        $this->assertDatabaseMissing('stores', ['id' => $store1->getId()]);

        // Debería cambiar automáticamente a store 2 porque es el único que queda
        $settings->refresh();
        $this->assertEquals($store2->getId(), $settings->default_store_id);
    }
}

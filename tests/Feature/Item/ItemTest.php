<?php

namespace Tests\Feature\Item;

use App\Models\Category;
use App\Models\Company;
use App\Models\Role;
use App\Models\TaxRate;
use App\Models\TaxType;
use App\Models\Unit;
use App\Models\UnitType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ItemTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Company $company;

    private Unit $unit;

    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->company = Company::create(['name' => 'Test Company']);
        $role = Role::create(['name' => 'Admin', 'code' => 'admin', 'is_active' => true]);
        $this->user = User::factory()->create([
            'role_id' => $role->id,
            'active_company_id' => $this->company->id,
        ]);
        $this->user->companies()->attach($this->company->id);

        $unitType = UnitType::create([
            'company_id' => $this->company->id,
            'name' => 'Weight',
            'is_active' => true,
        ]);

        $this->unit = Unit::create([
            'company_id' => $this->company->id,
            'unit_type_id' => $unitType->id,
            'code' => 'kg',
            'name' => 'Kilogram',
        ]);

        $this->category = Category::create([
            'company_id' => $this->company->id,
            'name' => 'General',
            'is_active' => true,
        ]);
    }

    public function test_can_create_physical_item_with_profile(): void
    {
        $data = [
            'sku' => 'PHYS-001',
            'name' => 'Physical Item',
            'type' => 'physical',
            'unit_id' => $this->unit->id,
            'category_id' => $this->category->id,
            'sale_price' => 100.00,
            'physical_profile' => [
                'barcode' => '123456789',
                'dimension_unit' => 'm',
                'is_inventoriable' => true,
                'has_batches' => true,
                'stock_min' => 15.5,
                'has_stock_alert' => true,
            ],
            'quantity' => 50,
        ];

        $response = $this->actingAs($this->user)->postJson('/api/items', $data);

        $response->assertStatus(201)
            ->assertJsonPath('item.sku', 'PHYS-001')
            ->assertJsonPath('item.physical_profile.barcode', '123456789')
            ->assertJsonPath('item.physical_profile.dimension_unit', 'm')
            ->assertJsonPath('item.physical_profile.is_inventoriable', true)
            ->assertJsonPath('item.physical_profile.has_batches', true)
            ->assertJsonPath('item.physical_profile.stock_min', 15.5)
            ->assertJsonPath('item.physical_profile.has_stock_alert', true);

        $this->assertDatabaseHas('items', ['sku' => 'PHYS-001']);
        $this->assertDatabaseHas('item_physical_profiles', [
            'item_id' => $response->json('item.id'),
            'barcode' => '123456789',
            'has_batches' => true,
            'stock_min' => 15.5,
            'has_stock_alert' => true,
        ]);
    }

    public function test_can_create_service_item_with_profile(): void
    {
        $data = [
            'sku' => 'SERV-001',
            'name' => 'Service Item',
            'type' => 'service',
            'unit_id' => $this->unit->id,
            'category_id' => $this->category->id,
            'sale_price' => 50.00,
            'service_profile' => [
                'estimated_time' => 60,
                'req_scheduling' => true,
            ],
        ];

        $response = $this->actingAs($this->user)->postJson('/api/items', $data);

        $response->assertStatus(201)
            ->assertJsonPath('item.sku', 'SERV-001')
            ->assertJsonPath('item.service_profile.estimated_time', 60);

        $this->assertDatabaseHas('items', ['sku' => 'SERV-001']);
        $this->assertDatabaseHas('item_service_profiles', ['estimated_time' => 60]);
    }

    public function test_can_create_item_with_taxes(): void
    {
        $taxType = TaxType::create([
            'company_id' => $this->company->id,
            'name' => 'VAT',
            'code' => 'vat',
            'description' => 'VAT Tax',
            'operation' => \App\Enums\TaxOperation::ADD,
            'is_active' => true,
        ]);

        $taxRate = TaxRate::create([
            'company_id' => $this->company->id,
            'tax_type_id' => $taxType->id,
            'name' => 'VAT 21%',
            'percentage' => 21.00,
        ]);

        $data = [
            'sku' => 'TAX-001',
            'name' => 'Taxed Item',
            'type' => 'physical',
            'unit_id' => $this->unit->id,
            'tax_rate_ids' => [$taxRate->id],
            'physical_profile' => ['is_inventoriable' => true],
        ];

        $response = $this->actingAs($this->user)->postJson('/api/items', $data);

        $response->assertStatus(201);

        $item = \App\Models\Item::where('sku', 'TAX-001')->first();
        $this->assertDatabaseHas('item_tax_rates', [
            'item_id' => $item->id,
            'tax_rate_id' => $taxRate->id,
        ]);
    }

    public function test_can_update_item_profile_and_taxes(): void
    {
        // Setup initial item
        $item = \App\Models\Item::create([
            'company_id' => $this->company->id,
            'sku' => 'UPD-001',
            'name' => 'Original Name',
            'type' => 'physical',
            'unit_id' => $this->unit->id,
            'sale_price' => 10.00,
        ]);

        $item->physicalProfile()->create(['barcode' => 'OLD', 'is_inventoriable' => true]);

        // Setup taxes
        $taxType = TaxType::create(['company_id' => $this->company->id, 'name' => 'VAT', 'code' => 'vat', 'description' => 'VAT Tax']);
        $tax1 = TaxRate::create(['company_id' => $this->company->id, 'tax_type_id' => $taxType->id, 'name' => '10%', 'percentage' => 10]);
        $tax2 = TaxRate::create(['company_id' => $this->company->id, 'tax_type_id' => $taxType->id, 'name' => '21%', 'percentage' => 21]);

        $item->taxes()->attach($tax1->id);

        $updateData = [
            'name' => 'Updated Name',
            'tax_rate_ids' => [$tax2->id], // Switch tax
            'physical_profile' => [
                'barcode' => 'NEW-BARCODE',
                'has_batches' => true,
                'stock_min' => 20,
            ],
        ];

        $response = $this->actingAs($this->user)->putJson("/api/items/{$item->id}", $updateData);

        $response->assertStatus(200)
            ->assertJsonPath('item.name', 'Updated Name')
            ->assertJsonPath('item.physical_profile.barcode', 'NEW-BARCODE')
            ->assertJsonPath('item.physical_profile.has_batches', true)
            ->assertJsonPath('item.physical_profile.stock_min', 20);

        $this->assertDatabaseHas('items', ['name' => 'Updated Name']);
        $this->assertDatabaseHas('item_physical_profiles', [
            'barcode' => 'NEW-BARCODE',
            'has_batches' => true,
            'stock_min' => 20.0,
        ]);

        $this->assertDatabaseHas('item_tax_rates', ['item_id' => $item->id, 'tax_rate_id' => $tax2->id]);
        $this->assertDatabaseMissing('item_tax_rates', ['item_id' => $item->id, 'tax_rate_id' => $tax1->id]);
    }

    public function test_can_delete_item(): void
    {
        $item = \App\Models\Item::create([
            'company_id' => $this->company->id,
            'sku' => 'DEL-001',
            'name' => 'To Delete',
            'type' => 'physical',
            'unit_id' => $this->unit->id,
        ]);

        $response = $this->actingAs($this->user)->deleteJson("/api/items/{$item->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('items', ['id' => $item->id]);
    }
}

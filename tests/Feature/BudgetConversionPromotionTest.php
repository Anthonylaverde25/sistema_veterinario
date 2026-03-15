<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Document;
use App\Models\DocumentStatus;
use App\Models\DocumentType;
use App\Models\NumberSeries;
use App\Models\Partner;
use App\Models\PartnerRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BudgetConversionPromotionTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Company $company;

    protected function setUp(): void
    {
        parent::setUp();

        $this->company = Company::factory()->create();
        $this->user = User::factory()->create(['active_company_id' => $this->company->id]);
        $this->company->users()->attach($this->user->id);

        $this->seed(\Database\Seeders\DocumentTypeSeeder::class);
        $this->seed(\Database\Seeders\DocumentStatusSeeder::class);

        $this->actingAs($this->user, 'sanctum');
    }

    public function test_can_convert_budget_to_delivery_and_promote_prospect_to_client_with_address_and_type()
    {
        // 1. Crear un Partner que es solo Prospecto y no tiene CIF/VAT/Dirección
        $partner = Partner::factory()->create([
            'company_id' => $this->company->id,
            'vat_number' => null,
            'cif' => null,
            'type' => 'company',
        ]);
        
        PartnerRole::create([
            'partner_id' => $partner->id,
            'role' => 'prospect',
            'status' => 'active',
        ]);

        // 2. Crear un Presupuesto (QUO) aprobado para ese Prospecto
        $quoType = DocumentType::where('code', 'QUO')->first();
        $approvedStatus = DocumentStatus::where('key', 'approved')->first();

        $budget = Document::factory()->create([
            'company_id' => $this->company->id,
            'document_type_id' => $quoType->id,
            'document_status_id' => $approvedStatus->id,
            'partner_id' => $partner->id,
            'operation' => 'sale',
        ]);

        $budget->lines()->create([
            'name' => 'Test Product',
            'quantity' => 1,
            'unit_price' => 100,
            'line_subtotal' => 100,
            'line_total' => 100,
        ]);

        // 3. Preparar Serie de Numeración para el Albarán (DLV)
        $dlvType = DocumentType::where('code', 'DLV')->first();
        $numberSeries = NumberSeries::create([
            'company_id' => $this->company->id,
            'document_type_id' => $dlvType->id,
            'serie' => 'ALB-TEST',
            'year' => (int)date('Y'),
            'current_number' => 0,
        ]);

        // 4. Ejecutar la Conversión con datos fiscales, tipo y dirección
        $payload = [
            'number_series_id' => $numberSeries->id,
            'status_key' => 'draft',
            'partner_data' => [
                'vat_number' => 'ESB12345678',
                'cif' => 'B12345678',
                'type' => 'person', // Cambiamos de company a person
                'address' => [
                    'street' => 'Calle Gran Vía 1',
                    'city' => 'Madrid',
                    'state' => 'Madrid',
                    'postal_code' => '28013',
                    'country' => 'España',
                ]
            ]
        ];

        $response = $this->postJson("/api/documents/{$budget->id}/convert", $payload);

        // 5. Aserciones
        if ($response->status() !== 201) {
            dump($response->json());
        }
        $response->assertStatus(201);
        
        // Verificar que el presupuesto origen ahora es 'converted'
        $budget->refresh();
        $this->assertEquals('converted', $budget->status->key);

        // Verificar promoción del Partner
        $partner->refresh();
        $this->assertEquals('ESB12345678', $partner->vat_number);
        $this->assertEquals('B12345678', $partner->cif);
        $this->assertEquals('person', $partner->type->value);

        // Verificar roles
        $this->assertDatabaseMissing('partner_roles', ['partner_id' => $partner->id, 'role' => 'prospect']);
        $this->assertDatabaseHas('partner_roles', ['partner_id' => $partner->id, 'role' => 'client', 'status' => 'active']);

        // Verificar dirección polimórfica
        $this->assertDatabaseHas('addresses', [
            'addressable_id' => $partner->id,
            'addressable_type' => get_class($partner),
            'street' => 'Calle Gran Vía 1',
            'city' => 'Madrid',
            'postal_code' => '28013',
            'default' => true,
        ]);
    }

    public function test_can_convert_budget_to_delivery_for_existing_client_without_extra_data()
    {
        // 1. Crear un Partner que ya es Cliente con datos fiscales
        $partner = Partner::factory()->create([
            'company_id' => $this->company->id,
            'vat_number' => 'ESB87654321',
            'cif' => 'B87654321',
        ]);
        
        PartnerRole::create([
            'partner_id' => $partner->id,
            'role' => 'client',
            'status' => 'active',
        ]);

        // 2. Crear un Presupuesto (QUO) aprobado
        $quoType = DocumentType::where('code', 'QUO')->first();
        $approvedStatus = DocumentStatus::where('key', 'approved')->first();

        $budget = Document::factory()->create([
            'company_id' => $this->company->id,
            'document_type_id' => $quoType->id,
            'document_status_id' => $approvedStatus->id,
            'partner_id' => $partner->id,
            'operation' => 'sale',
        ]);

        $budget->lines()->create([
            'name' => 'Existing Client Product',
            'quantity' => 2,
            'unit_price' => 50,
            'line_subtotal' => 100,
            'line_total' => 100,
        ]);

        // 3. Preparar Serie de Numeración
        $dlvType = DocumentType::where('code', 'DLV')->first();
        $numberSeries = NumberSeries::create([
            'company_id' => $this->company->id,
            'document_type_id' => $dlvType->id,
            'serie' => 'ALB-EXIST',
            'year' => (int)date('Y'),
            'current_number' => 0,
        ]);

        // 4. Ejecutar la Conversión SIN partner_data (ya es cliente)
        $payload = [
            'number_series_id' => $numberSeries->id,
            'status_key' => 'draft',
        ];

        $response = $this->postJson("/api/documents/{$budget->id}/convert", $payload);

        // 5. Aserciones
        $response->assertStatus(201);
        
        // El partner debe mantener sus datos originales
        $partner->refresh();
        $this->assertEquals('ESB87654321', $partner->vat_number);
        
        // Debe seguir siendo cliente
        $this->assertDatabaseHas('partner_roles', [
            'partner_id' => $partner->id,
            'role' => 'client',
        ]);
    }
}

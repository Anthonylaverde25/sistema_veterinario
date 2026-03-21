<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Document;
use App\Models\DocumentStatus;
use App\Models\DocumentType;
use App\Models\NumberSeries;
use App\Models\Partner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PartialFulfillmentTest extends TestCase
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

    public function test_can_fulfill_budget_partially_and_then_fully()
    {
        // 1. Preparar datos
        $partner = Partner::factory()->create(['company_id' => $this->company->id]);
        $quoType = DocumentType::where('code', 'QUO')->first();
        $dlvType = DocumentType::where('code', 'DLV')->first();
        $approvedStatus = DocumentStatus::where('key', 'approved')->first();

        $budget = Document::factory()->create([
            'company_id' => $this->company->id,
            'document_type_id' => $quoType->id,
            'document_status_id' => $approvedStatus->id,
            'partner_id' => $partner->id,
            'operation' => 'sale',
        ]);

        $lineA = $budget->lines()->create([
            'name' => 'Product A',
            'quantity' => 10,
            'unit_price' => 100,
            'line_subtotal' => 1000,
            'line_total' => 1000,
        ]);

        $lineB = $budget->lines()->create([
            'name' => 'Product B',
            'quantity' => 20,
            'unit_price' => 50,
            'line_subtotal' => 1000,
            'line_total' => 1000,
        ]);

        $numberSeries = NumberSeries::create([
            'company_id' => $this->company->id,
            'document_type_id' => $dlvType->id,
            'serie' => 'ALB-PARTIAL',
            'year' => (int) date('Y'),
            'current_number' => 0,
        ]);

        // 2. Ejecutar PRIMERA conversión parcial (4 de A, 10 de B)
        $payload1 = [
            'number_series_id' => $numberSeries->id,
            'status_key' => 'draft',
            'lines' => [
                ['source_line_id' => $lineA->id, 'quantity' => 4],
                ['source_line_id' => $lineB->id, 'quantity' => 10],
            ],
        ];

        $response1 = $this->postJson("/api/documents/{$budget->id}/convert", $payload1);
        $response1->assertStatus(201);

        // Aserciones de estado y saldos tras primer paso
        $budget->refresh();
        $this->assertEquals('partially_converted', $budget->status->key);
        $this->assertEquals(4, $budget->lines()->find($lineA->id)->processed_quantity);
        $this->assertEquals(10, $budget->lines()->find($lineB->id)->processed_quantity);

        // 3. Ejecutar SEGUNDA conversión (6 de A, 10 de B -> El resto)
        $payload2 = [
            'number_series_id' => $numberSeries->id,
            'status_key' => 'draft',
            'lines' => [
                ['source_line_id' => $lineA->id, 'quantity' => 6],
                ['source_line_id' => $lineB->id, 'quantity' => 10],
            ],
        ];

        $response2 = $this->postJson("/api/documents/{$budget->id}/convert", $payload2);
        $response2->assertStatus(201);

        // Aserciones finales: El presupuesto debe quedar CERRADO
        $budget->refresh();
        $this->assertEquals('converted', $budget->status->key);
        $this->assertEquals(10, $budget->lines()->find($lineA->id)->processed_quantity);
        $this->assertEquals(20, $budget->lines()->find($lineB->id)->processed_quantity);

        // 4. Intentar albaranar 1 unidad más debe fallar (Sobre-fulfillment)
        $payload3 = [
            'number_series_id' => $numberSeries->id,
            'status_key' => 'draft',
            'lines' => [
                ['source_line_id' => $lineA->id, 'quantity' => 1],
            ],
        ];

        $response3 = $this->postJson("/api/documents/{$budget->id}/convert", $payload3);
        $response3->assertStatus(422);
        $this->assertStringContainsString('ya ha sido convertido totalmente', $response3->json('message'));
    }
}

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

class DocumentProtocolMasterTest extends TestCase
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

        // 1. Crear tipos de documento básicos que el seeder espera
        DocumentType::create(['company_id' => $this->company->id, 'name' => 'Factura de Venta', 'code' => 'INV', 'module' => 'SALES']);
        DocumentType::create(['company_id' => $this->company->id, 'name' => 'Albarán de Venta', 'code' => 'DLV', 'module' => 'SALES']);
        DocumentType::create(['company_id' => $this->company->id, 'name' => 'Presupuesto', 'code' => 'QUO', 'module' => 'SALES']);

        // 2. Ejecutar seeder
        $this->seed(\Database\Seeders\DocumentStatusSeeder::class);
        $this->seed(\Database\Seeders\CurrencySeeder::class);

        // 3. Crear una caja registradora y abrir sesión para el usuario de prueba
        $register = \App\Models\CashRegister::create([
            'company_id' => $this->company->id,
            'name' => 'Default Register',
            'status' => 'active',
        ]);
        \App\Models\CashRegisterSession::create([
            'cash_register_id' => $register->id,
            'opened_by_id' => $this->user->id,
            'opened_at' => now()->format('Y-m-d H:i:s'),
            'opening_balance' => 0,
            'status' => 'open',
        ]);

        $this->actingAs($this->user, 'sanctum');
    }

    /**
     * TEST 1: Reversibilidad Borrador <-> Validado
     */
    public function test_document_reversibility_between_draft_and_validated()
    {
        $partner = Partner::factory()->create(['company_id' => $this->company->id]);

        // 1. Crear en Borrador
        $payload = [
            'document_type_code' => 'DLV',
            'partner_id' => $partner->id,
            'issue_date' => now()->toDateString(),
            'status_key' => 'draft',
            'lines' => [['name' => 'Item 1', 'quantity' => 1, 'unit_price' => 100]],
        ];

        $response = $this->postJson('/api/documents', $payload);
        $docId = $response->json('data.id');
        $this->assertEquals('draft', $response->json('data.status.key'));

        // 2. Pasar a Validado
        $response = $this->putJson("/api/documents/{$docId}", ['status_key' => 'validated']);
        $response->assertStatus(200);
        $this->assertEquals('validated', $response->json('data.status.key'));

        // 3. Revertir a Borrador (Permitido por el Protocolo Maestro)
        $response = $this->putJson("/api/documents/{$docId}", ['status_key' => 'draft']);
        $response->assertStatus(200);
        $this->assertEquals('draft', $response->json('data.status.key'));
    }

    /**
     * TEST 2: Inmutabilidad Transaccional en Entregado
     */
    public function test_document_is_immutable_once_delivered()
    {
        $type = DocumentType::where('code', 'DLV')->first();
        $partner = Partner::factory()->create(['company_id' => $this->company->id]);

        // Crear serie para que pueda pasar a delivered (requiere numeración)
        NumberSeries::create([
            'company_id' => $this->company->id,
            'document_type_id' => $type->id,
            'serie' => 'ALB',
            'year' => now()->year,
            'current_number' => 0,
        ]);

        // 1. Crear documento Entregado
        $payload = [
            'document_type_code' => 'DLV',
            'partner_id' => $partner->id,
            'issue_date' => now()->toDateString(),
            'status_key' => 'delivered',
            'lines' => [['name' => 'Item 1', 'quantity' => 1, 'unit_price' => 100]],
        ];
        $response = $this->postJson('/api/documents', $payload);
        $docId = $response->json('data.id');

        // 2. Intentar editar líneas (Debe fallar con DocumentImmutableException -> ahora se renderiza como 422)
        $updatePayload = [
            'lines' => [['name' => 'Item Editado', 'quantity' => 10, 'unit_price' => 500]],
        ];
        $response = $this->putJson("/api/documents/{$docId}", $updatePayload);

        $response->assertStatus(422);
        $response->assertJsonFragment(['message' => "El documento (Albarán de Venta) no puede ser editado en estado 'delivered'. Utilice acciones compensatorias (Devolución, Factura Rectificativa) para realizar correcciones."]);
    }

    /**
     * TEST 3: Cascada de Saneamiento de Pagos
     */
    public function test_sanitization_waterfall_distributes_payment_to_child_invoices()
    {
        $dlvType = DocumentType::where('code', 'DLV')->first();
        $invType = DocumentType::where('code', 'INV')->first();
        $partner = Partner::factory()->create(['company_id' => $this->company->id]);

        // 1. Crear Albarán de $100
        $dlv = Document::create([
            'company_id' => $this->company->id,
            'document_type_id' => $dlvType->id,
            'partner_id' => $partner->id,
            'operation' => 'sale',
            'currency_id' => 1,
            'total' => 100.00,
            'subtotal' => 100.00,
            'tax_total' => 0,
            'document_status_id' => DocumentStatus::where('key', 'delivered')->first()->id,
            'created_by' => $this->user->id,
        ]);

        // 2. Crear Factura Hija de $30 vinculada al Albarán
        $inv = Document::create([
            'company_id' => $this->company->id,
            'document_type_id' => $invType->id,
            'partner_id' => $partner->id,
            'operation' => 'sale',
            'currency_id' => 1,
            'total' => 30.00,
            'subtotal' => 30.00,
            'tax_total' => 0,
            'document_status_id' => DocumentStatus::where('key', 'issued')->first()->id,
            'created_by' => $this->user->id,
        ]);

        // Vincularlos en la tabla document_links
        $dlv->successors()->attach($inv->id, ['relation_type' => 'conversion']);

        // 3. Registrar Pago de $50 sobre el ALBARÁN
        $paymentPayload = [
            'amount' => 50.00,
            'payment_date' => now()->toDateString(),
            'reference' => 'Pago Test Cascada',
        ];

        $response = $this->postJson("/api/documents/{$dlv->id}/payments", $paymentPayload);
        $response->assertStatus(201); // Created

        // 4. VERIFICACIONES

        // A. La Factura Hija debe estar COBRADA ($30 saldados)
        $this->assertDatabaseHas('documents', [
            'id' => $inv->id,
            'document_status_id' => DocumentStatus::where('key', 'collected')->first()->id,
        ]);
        $this->assertDatabaseHas('document_payments', [
            'document_id' => $inv->id,
            'amount' => 30.00,
        ]);

        // B. El Albarán debe tener el remanente de $20 en Reserva
        $this->assertDatabaseHas('document_payments', [
            'document_id' => $dlv->id,
            'amount' => 20.00,
        ]);

        // C. El estado del albarán debe ser Pendiente de Facturar (porque tiene un pago en reserva)
        $this->assertDatabaseHas('documents', [
            'id' => $dlv->id,
            'document_status_id' => DocumentStatus::where('key', 'pending_invoice')->first()->id,
        ]);
    }

    /**
     * TEST 4: Facturación Parcial de Albarán activa 'pending_invoice'
     */
    public function test_partial_invoicing_of_delivery_note_sets_pending_invoice_status()
    {
        $dlvType = DocumentType::where('code', 'DLV')->first();
        $partner = Partner::factory()->create(['company_id' => $this->company->id]);

        // 1. Crear Albarán de 10 unidades
        $dlv = Document::create([
            'company_id' => $this->company->id,
            'document_type_id' => $dlvType->id,
            'partner_id' => $partner->id,
            'operation' => 'sale',
            'currency_id' => 1,
            'total' => 100.00,
            'subtotal' => 100.00,
            'document_status_id' => DocumentStatus::where('key', 'delivered')->first()->id,
            'created_by' => $this->user->id,
        ]);

        // Crear línea de albarán (Eloquent directo)
        \App\Models\DocumentLine::create([
            'document_id' => $dlv->id,
            'name' => 'Item 1',
            'quantity' => 10,
            'unit_price' => 10.00,
            'line_subtotal' => 100.00,
            'line_total' => 100.00,
        ]);

        // 2. Facturar PARCIALMENTE (solo 5 unidades)
        $convertPayload = [
            'source_id' => $dlv->id,
            'created_by' => $this->user->id,
            'status_key' => 'issued',
            'lines' => [
                ['source_line_id' => $dlv->lines()->first()->id, 'quantity' => 5],
            ],
        ];

        $response = $this->postJson("/api/documents/{$dlv->id}/convert", $convertPayload);
        $response->assertStatus(201);

        // 3. El Albarán debe estar en estado 'pending_invoice' (Protocolo Maestro)
        $this->assertDatabaseHas('documents', [
            'id' => $dlv->id,
            'document_status_id' => DocumentStatus::where('key', 'pending_invoice')->first()->id,
        ]);
    }
}

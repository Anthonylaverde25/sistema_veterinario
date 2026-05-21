<?php

namespace Tests\Feature\Api\Document;

use App\Models\Company;
use App\Models\Currency;
use App\Models\Document;
use App\Models\DocumentStatus;
use App\Models\DocumentType;
use App\Models\NumberSeries;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DocumentPaymentApiTest extends TestCase
{
    use RefreshDatabase;

    private Company $company;

    private User $user;

    private DocumentType $docType;

    private DocumentStatus $statusIssued;

    private NumberSeries $numberSeries;

    protected function setUp(): void
    {
        parent::setUp();

        $this->company = Company::factory()->create();
        $this->user = User::factory()->create(['active_company_id' => $this->company->id]);
        $this->actingAs($this->user, 'sanctum');

        $this->docType = DocumentType::factory()->create([
            'module' => 'Sales',
            'code' => 'INV',
        ]);

        $this->statusIssued = DocumentStatus::factory()->create([
            'key' => 'issued',
            'name' => 'Issued',
        ]);

        $statusPartial = DocumentStatus::factory()->create([
            'key' => 'partially_collected',
            'name' => 'Partially Collected',
        ]);

        $this->docType->statuses()->attach([
            $this->statusIssued->id,
            $statusPartial->id,
        ]);

        $this->numberSeries = NumberSeries::factory()->create([
            'company_id' => $this->company->id,
            'document_type_id' => $this->docType->id,
        ]);

        Currency::factory()->create(['id' => 1]);

        // Crear una caja registradora y abrir sesión para el usuario de prueba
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
    }

    public function test_can_list_payments_for_a_document(): void
    {
        $document = Document::factory()->create([
            'company_id' => $this->company->id,
            'document_type_id' => $this->docType->id,
            'document_status_id' => $this->statusIssued->id,
            'total' => 100.00,
            'operation' => 'sale',
            'currency_id' => 1,
        ]);

        // Record a manual payment via Eloquent
        $document->payments()->create([
            'company_id' => $this->company->id,
            'amount' => 50.00,
            'payment_date' => now(),
            'created_by' => $this->user->id,
        ]);

        $response = $this->getJson("/api/documents/{$document->id}/payments");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'data' => [
                    '*' => [
                        'id',
                        'amount',
                        'payment_date',
                        'reference',
                        'notes',
                        'created_at',
                    ],
                ],
            ]);

        $this->assertCount(1, $response->json('data'));
    }

    public function test_can_store_a_payment_via_api(): void
    {
        $document = Document::factory()->create([
            'company_id' => $this->company->id,
            'document_type_id' => $this->docType->id,
            'document_status_id' => $this->statusIssued->id,
            'total' => 100.00,
            'operation' => 'sale',
            'currency_id' => 1,
        ]);

        $payload = [
            'amount' => 25.00,
            'payment_date' => now()->format('Y-m-d'),
            'notes' => 'API payment test',
        ];

        $response = $this->postJson("/api/documents/{$document->id}/payments", $payload);

        $response->assertStatus(201)
            ->assertJsonPath('message', 'Payment recorded successfully.')
            ->assertJsonPath('data.amount', 25);

        $this->assertDatabaseHas('document_payments', [
            'document_id' => $document->id,
            'amount' => 25.00,
            'notes' => 'API payment test',
        ]);
    }

    public function test_validates_payment_amount_is_positive(): void
    {
        $document = Document::factory()->create([
            'company_id' => $this->company->id,
            'document_type_id' => $this->docType->id,
            'document_status_id' => $this->statusIssued->id,
            'total' => 100.00,
            'operation' => 'sale',
            'currency_id' => 1,
        ]);

        $payload = [
            'amount' => -10,
            'payment_date' => now()->format('Y-m-d'),
        ];

        $response = $this->postJson("/api/documents/{$document->id}/payments", $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['amount']);
    }
}

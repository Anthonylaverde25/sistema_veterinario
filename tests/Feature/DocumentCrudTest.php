<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\DocumentType;
use App\Models\NumberSeries;
use App\Models\Partner;
use App\Models\TaxRate;
use App\Models\TaxType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DocumentCrudTest extends TestCase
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

        $this->seed(\Database\Seeders\DocumentStatusSeeder::class);

        $this->actingAs($this->user, 'sanctum');
    }

    public function test_can_create_a_sales_document_with_lines_and_taxes()
    {
        $documentType = DocumentType::factory()->create([
            'code' => 'INV',
            'module' => 'sales',
        ]);

        $draftStatus = \App\Models\DocumentStatus::where('key', 'draft')->first();
        $issuedStatus = \App\Models\DocumentStatus::where('key', 'issued')->first();
        $documentType->statuses()->sync([$draftStatus->id, $issuedStatus->id]);

        $partner = Partner::factory()->create(['company_id' => $this->company->id]);
        // Asegurarnos de que el partner tenga una dirección para el snapshot
        $partner->addresses()->create([
            'address' => 'Test Street 123',
            'city' => 'Test City',
            'country' => 'Test Country',
            'is_primary' => true,
        ]);

        $numberSeries = NumberSeries::create([
            'company_id' => $this->company->id,
            'document_type_id' => $documentType->id,
            'serie' => 'F2024',
            'year' => 2024,
            'current_number' => 10,
        ]);

        $taxType = TaxType::create([
            'company_id' => $this->company->id,
            'name' => 'IVA',
            'code' => 'IVA',
            'description' => 'IVA Test',
            'operation' => 'add',
        ]);

        $taxRate = TaxRate::create([
            'company_id' => $this->company->id,
            'tax_type_id' => $taxType->id,
            'percentage' => 21.00,
            'name' => 'IVA 21%',
        ]);

        $currency = \App\Models\Currency::factory()->create(['id' => 1]);

        // 3. Payload simulating frontend request
        $payload = [
            'document_type_code' => 'INV',
            'partner_id' => $partner->id,
            'issue_date' => now()->toDateString(),
            'due_date' => now()->addDays(30)->toDateString(),
            'number_series_id' => $numberSeries->id,
            'currency_id' => 1,
            'exchange_rate' => 1.0,
            'status_key' => 'issued',
            'notes' => 'Test invoice created via Clean Architecture',
            'lines' => [
                [
                    'item_id' => null, // ad-hoc item
                    'name' => 'Consulting Services',
                    'description' => '10 hours of consulting',
                    'quantity' => 10,
                    'unit_price' => 50.00, // Subtotal: 500
                    'discount_percentage' => 10, // Discount: 50 -> Taxable Base: 450
                    'tax_rates' => [$taxRate->id], // Tax: 450 * 21% = 94.5
                ],
            ],
        ];

        // 4. Executar el request
        $response = $this->postJson('/api/documents', $payload);

        // 5. Aserciones
        $response->assertStatus(201);
        $response->assertJsonStructure([
            'data' => [
                'id',
                'document_type_code',
                'operation',
                'status',
                'subtotal',
                'discount_total',
                'tax_total',
                'total',
                'series',
                'number',
                'number_serie',
                'partner_snapshot',
                'billing_snapshot',
                'lines' => [
                    '*' => [
                        'id',
                        'name',
                        'quantity',
                        'unit_price',
                        'discount_amount',
                        'line_subtotal',
                        'tax_amount',
                        'line_total',
                        'taxes',
                    ],
                ],
                'tax_summaries',
            ],
        ]);

        // Verificar datos exactos de matemáticas
        $response->assertJsonPath('data.operation', 'sale');
        $response->assertJsonPath('data.subtotal', 450);
        $response->assertJsonPath('data.discount_total', 50);
        $response->assertJsonPath('data.tax_total', 94.5);
        $response->assertJsonPath('data.total', 544.5);

        // Verificar serie auto-incrementada
        $response->assertJsonPath('data.series', 'F2024');
        $response->assertJsonPath('data.number', 11);
        $response->assertJsonPath('data.number_serie', 'F2024-2024-000011');

        // Verificar base de datos
        $this->assertDatabaseHas('documents', [
            'id' => $response->json('data.id'),
            'total' => 544.5,
            'issued_by' => $this->user->id,
        ]);

        $this->assertDatabaseHas('document_lines', [
            'document_id' => $response->json('data.id'),
            'name' => 'Consulting Services',
            'tax_amount' => 94.5,
            'line_total' => 544.5,
        ]);

        $this->assertDatabaseHas('document_tax_summaries', [
            'document_id' => $response->json('data.id'),
            'tax_rate_id' => $taxRate->id,
            'base_amount' => 450.0,
            'tax_amount' => 94.5,
        ]);
    }
}

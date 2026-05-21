<?php

namespace Tests\Feature;

use App\Models\CashRegister;
use App\Models\Company;
use App\Models\Currency;
use App\Models\Document;
use App\Models\DocumentStatus;
use App\Models\DocumentType;
use App\Models\Partner;
use App\Models\PaymentMethod;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CashRegisterTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Company $company;

    private CashRegister $register;

    private PaymentMethod $paymentMethod;

    protected function setUp(): void
    {
        parent::setUp();

        $this->company = Company::factory()->create();
        $this->user = User::factory()->create(['active_company_id' => $this->company->id]);
        $this->company->users()->attach($this->user->id);

        $this->register = CashRegister::create([
            'company_id' => $this->company->id,
            'name' => 'Test Register',
            'status' => 'active',
        ]);

        $this->paymentMethod = PaymentMethod::create([
            'company_id' => $this->company->id,
            'name' => 'Efectivo',
            'type' => 'cash',
        ]);

        $this->seed(\Database\Seeders\DocumentStatusSeeder::class);
        $this->seed(\Database\Seeders\DocumentTypeSeeder::class);

        // Link statuses to document types
        $allStatuses = DocumentStatus::all();
        DocumentType::all()->each(function ($type) use ($allStatuses) {
            $type->statuses()->sync($allStatuses->pluck('id'));
        });

        $this->actingAs($this->user, 'sanctum');
    }

    /** @test */
    public function it_can_list_and_create_cash_registers()
    {
        $response = $this->getJson(route('cash-registers.index'));
        $response->assertStatus(200)
            ->assertJsonCount(1, 'data');

        $response = $this->postJson(route('cash-registers.store'), [
            'name' => 'New Register',
        ]);
        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'New Register');
    }

    /** @test */
    public function it_can_open_and_close_a_cash_register_session()
    {
        // 1. Verify current session is inactive
        $response = $this->getJson(route('cash-registers.sessions.current'));
        $response->assertStatus(200)
            ->assertJsonPath('active', false);

        // 2. Open session
        $response = $this->postJson(route('cash-registers.sessions.open'), [
            'cash_register_id' => $this->register->id,
            'notes' => 'Apertura de turno mañana',
        ]);
        $response->assertStatus(201)
            ->assertJsonPath('data.opening_balance', 0)
            ->assertJsonPath('data.status', 'open');

        // 3. Verify current session is active
        $response = $this->getJson(route('cash-registers.sessions.current'));
        $response->assertStatus(200)
            ->assertJsonPath('active', true)
            ->assertJsonPath('data.summary.opening_balance', 0)
            ->assertJsonPath('data.summary.calculated_balance', 0);

        // 4. Try to open another session (should fail)
        $response = $this->postJson(route('cash-registers.sessions.open'), [
            'cash_register_id' => $this->register->id,
        ]);
        $response->assertStatus(422)
            ->assertJsonValidationErrors('cash_register');

        // 5. Close session
        $response = $this->postJson(route('cash-registers.sessions.close'), [
            'notes' => 'Cierre de turno correcto',
        ]);
        $response->assertStatus(200);

        // 6. Verify current session is inactive again
        $response = $this->getJson(route('cash-registers.sessions.current'));
        $response->assertStatus(200)
            ->assertJsonPath('active', false);
    }

    /** @test */
    public function it_uses_last_closed_balance_as_opening_balance_when_reopening_register()
    {
        $this->postJson(route('cash-registers.sessions.open'), [
            'cash_register_id' => $this->register->id,
        ])->assertStatus(201);

        $movementResponse = $this->postJson(route('cash-registers.movements.record'), [
            'amount' => 325.25,
            'type' => 'deposit',
            'payment_method_id' => $this->paymentMethod->id,
            'notes' => 'Fondo final para próximo turno',
        ]);
        $movementResponse->assertStatus(201);
        $movementId = $movementResponse->json('data.id');

        // Toggle checked to allow closing
        $this->patchJson(route('cash-registers.movements.toggle-checked', ['id' => $movementId]))
            ->assertStatus(200);

        $this->postJson(route('cash-registers.sessions.close'), [
            'notes' => 'Cierre con saldo final para reapertura',
        ])->assertStatus(200);

        $response = $this->postJson(route('cash-registers.sessions.open'), [
            'cash_register_id' => $this->register->id,
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.opening_balance', 325.25);
    }

    /** @test */
    public function it_cannot_close_session_if_there_are_unchecked_movements()
    {
        // 1. Open register
        $this->postJson(route('cash-registers.sessions.open'), [
            'cash_register_id' => $this->register->id,
        ])->assertStatus(201);

        // 2. Record movement (will be checked = false by default)
        $response = $this->postJson(route('cash-registers.movements.record'), [
            'amount' => 50.00,
            'type' => 'deposit',
            'payment_method_id' => $this->paymentMethod->id,
            'notes' => 'Test movement',
        ]);
        $response->assertStatus(201);
        $movementId = $response->json('data.id');

        // 3. Try to close session (should fail)
        $responseClose = $this->postJson(route('cash-registers.sessions.close'), [
            'notes' => 'Try to close with unchecked',
        ]);
        $responseClose->assertStatus(422)
            ->assertJsonValidationErrors('cash_register')
            ->assertJsonPath('message', 'No se puede cerrar la sesión de caja porque existen movimientos sin verificar.');

        // 4. Toggle checked via API
        $this->patchJson(route('cash-registers.movements.toggle-checked', ['id' => $movementId]))
            ->assertStatus(200)
            ->assertJsonPath('data.checked', true);

        // 5. Close session (should now succeed)
        $this->postJson(route('cash-registers.sessions.close'), [
            'notes' => 'Close after verification',
        ])->assertStatus(200);
    }

    /** @test */
    public function it_can_record_manual_deposits_and_withdrawals()
    {
        // Open register
        $this->postJson(route('cash-registers.sessions.open'), [
            'cash_register_id' => $this->register->id,
        ]);

        // Record deposit (Ingreso manual)
        $response = $this->postJson(route('cash-registers.movements.record'), [
            'amount' => 50.00,
            'type' => 'deposit',
            'payment_method_id' => $this->paymentMethod->id,
            'notes' => 'Fondo extra sencillo',
        ]);
        $response->assertStatus(201)
            ->assertJsonPath('data.amount', 50)
            ->assertJsonPath('data.direction', 'in')
            ->assertJsonPath('data.type', 'deposit');

        // Record withdrawal (Retiro manual)
        $response = $this->postJson(route('cash-registers.movements.record'), [
            'amount' => 30.00,
            'type' => 'withdrawal',
            'payment_method_id' => $this->paymentMethod->id,
            'notes' => 'Pago de mensajería',
        ]);
        $response->assertStatus(201)
            ->assertJsonPath('data.amount', 30)
            ->assertJsonPath('data.direction', 'out')
            ->assertJsonPath('data.type', 'withdrawal');

        // Verify current session summary and calculations
        $response = $this->getJson(route('cash-registers.sessions.current'));
        $response->assertStatus(200)
            ->assertJsonPath('active', true)
            ->assertJsonPath('data.summary.total_inflows', 50)
            ->assertJsonPath('data.summary.total_outflows', 30)
            ->assertJsonPath('data.summary.calculated_balance', 20)
            ->assertJsonCount(2, 'data.movements');
    }

    /** @test */
    public function it_blocks_payment_recordings_if_no_cash_register_session_is_open()
    {
        // Setup document
        $partner = Partner::factory()->create(['company_id' => $this->company->id]);
        Currency::factory()->create(['id' => 1]);
        $issuedStatus = DocumentStatus::where('key', 'issued')->first();

        $document = Document::create([
            'company_id' => $this->company->id,
            'document_type_id' => DocumentType::where('code', 'TKT')->first()->id,
            'partner_id' => $partner->id,
            'document_status_id' => $issuedStatus->id,
            'currency_id' => 1,
            'operation' => 'sale',
            'total' => 100.00,
            'created_by' => $this->user->id,
        ]);

        // Record payment without open cash register session (should fail)
        $response = $this->postJson("/api/documents/{$document->id}/payments", [
            'amount' => 100.00,
            'payment_date' => now()->toDateString(),
            'payment_method_id' => $this->paymentMethod->id,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('cash_register')
            ->assertJsonPath('message', 'No existe una sesión de caja registradora abierta para este usuario. Debe abrir una caja para poder registrar pagos.');
    }

    /** @test */
    public function it_records_payment_and_automatically_creates_cash_register_movement()
    {
        // Open cash register
        $this->postJson(route('cash-registers.sessions.open'), [
            'cash_register_id' => $this->register->id,
        ]);

        // Setup document
        $partner = Partner::factory()->create(['company_id' => $this->company->id]);
        Currency::factory()->create(['id' => 1]);
        $issuedStatus = DocumentStatus::where('key', 'issued')->first();

        $document = Document::create([
            'company_id' => $this->company->id,
            'document_type_id' => DocumentType::where('code', 'TKT')->first()->id,
            'partner_id' => $partner->id,
            'document_status_id' => $issuedStatus->id,
            'currency_id' => 1,
            'operation' => 'sale',
            'total' => 85.50,
            'created_by' => $this->user->id,
        ]);

        // Record payment with open session (should succeed)
        $response = $this->postJson("/api/documents/{$document->id}/payments", [
            'amount' => 85.50,
            'payment_date' => now()->toDateString(),
            'payment_method_id' => $this->paymentMethod->id,
        ]);
        $response->assertStatus(201);

        // Verify cash register movement was created automatically
        $this->assertDatabaseHas('cash_register_movements', [
            'amount' => 85.50,
            'direction' => 'in',
            'type' => 'payment',
            'payment_method_id' => $this->paymentMethod->id,
        ]);

        // Verify current session summary includes the payment
        $response = $this->getJson(route('cash-registers.sessions.current'));
        $response->assertStatus(200)
            ->assertJsonPath('active', true)
            ->assertJsonPath('data.summary.total_inflows', 85.5)
            ->assertJsonPath('data.summary.calculated_balance', 85.5)
            ->assertJsonCount(1, 'data.movements')
            ->assertJsonPath('data.movements.0.type', 'payment')
            ->assertJsonPath('data.movements.0.notes', 'Pago de documento');
    }
}

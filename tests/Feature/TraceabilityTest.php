<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Document;
use App\Models\Partner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Activitylog\Models\Activity;
use Tests\TestCase;

class TraceabilityTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Company $company;

    protected function setUp(): void
    {
        parent::setUp();
        $this->company = Company::factory()->create();
        $this->user = User::factory()->create([
            'active_company_id' => $this->company->id,
        ]);
        $this->actingAs($this->user);
    }

    /** @test */
    public function it_automatically_assigns_created_by_observer()
    {
        $document = Document::factory()->create([
            'company_id' => $this->company->id,
            'created_by' => null, // Debería ser sobreescrito por el Observer
        ]);

        $this->assertEquals($this->user->id, $document->created_by);
        $this->assertDatabaseHas('documents', [
            'id' => $document->id,
            'created_by' => $this->user->id,
        ]);
    }

    /** @test */
    public function it_automatically_assigns_updated_by_observer()
    {
        $document = Document::factory()->create(['company_id' => $this->company->id]);

        $otherUser = User::factory()->create();
        $this->actingAs($otherUser);

        $issuedStatus = \App\Models\DocumentStatus::firstOrCreate(
            ['key' => 'issued'],
            [
                'name' => 'Emitida',
                'color' => 'success',
                'icon' => 'check-circle',
                'is_final' => true,
                'sort_order' => 20,
            ]
        );
        $document->update(['document_status_id' => $issuedStatus->id]);

        $this->assertEquals($otherUser->id, $document->updated_by);
        $this->assertDatabaseHas('documents', [
            'id' => $document->id,
            'updated_by' => $otherUser->id,
        ]);
    }

    /** @test */
    public function it_logs_activity_when_a_document_is_created()
    {
        $document = Document::factory()->create(['company_id' => $this->company->id]);

        $this->assertCount(1, Activity::all());
        $log = Activity::latest()->first();

        $this->assertEquals('created', $log->description);
        $this->assertEquals(Document::class, $log->subject_type);
        $this->assertEquals($document->id, $log->subject_id);
    }

    /** @test */
    public function it_logs_only_dirty_attributes_on_update()
    {
        $document = Document::factory()->create([
            'company_id' => $this->company->id,
            'total' => 100,
        ]);

        $document->update(['total' => 200]);

        $log = Activity::all()->last();

        $this->assertEquals('updated', $log->description);
        $this->assertEquals(100, $log->properties['old']['total']);
        $this->assertEquals(200, $log->properties['attributes']['total']);

        // No debería registrar campos que no cambiaron
        $this->assertArrayNotHasKey('company_id', $log->properties['attributes']);
    }

    /** @test */
    public function it_logs_activity_for_partners()
    {
        $partner = Partner::factory()->create([
            'company_id' => $this->company->id,
            'name' => 'Original Name',
        ]);

        $partner->update(['name' => 'Updated Name']);

        $log = Activity::all()->last();

        $this->assertEquals(Partner::class, $log->subject_type);
        $this->assertEquals('Updated Name', $log->properties['attributes']['name']);
    }

    /** @test */
    public function it_verifies_audit_relationships_in_document()
    {
        $updater = User::factory()->create();
        $canceller = User::factory()->create();

        $document = Document::factory()->create([
            'company_id' => $this->company->id,
            'created_by' => $this->user->id,
            'issued_by' => $this->user->id,
            'updated_by' => $updater->id,
            'cancelled_by' => $canceller->id,
            'cancelled_at' => now(),
        ]);

        $this->assertTrue($document->creator->is($this->user));
        $this->assertTrue($document->issuer->is($this->user));
        $this->assertTrue($document->updater->is($updater));
        $this->assertTrue($document->canceller->is($canceller));
    }
}

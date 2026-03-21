<?php

namespace Tests\Unit\Infrastructure\Mappers;

use App\Infrastructure\Persistence\Mappers\Document\DocumentMapper;
use App\Models\Document as EloquentDocument;
use App\Domain\Entities\Document\Document;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DocumentMapperIntegrityTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Verifica que el Mapper convierta correctamente de Eloquent a Dominio
     * y que no se pierdan campos críticos en el proceso.
     */
    public function test_mapper_converts_eloquent_to_domain_correctly(): void
    {
        // 1. Creamos las dependencias reales
        $company = \App\Models\Company::factory()->create();
        $user = \App\Models\User::factory()->create(['active_company_id' => $company->id]);
        $docType = \App\Models\DocumentType::factory()->create();
        $status = \App\Models\DocumentStatus::factory()->create();

        // 2. Creamos un modelo Eloquent con datos completos y relaciones válidas
        $eloquent = EloquentDocument::factory()->create([
            'company_id' => $company->id,
            'document_type_id' => $docType->id,
            'document_status_id' => $status->id,
            'created_by' => $user->id,
            'number_serie' => 'TEST-2026-0001',
            'operation' => 'sale',
            'total' => 100.50,
            'external_reference' => 'REF-123',
        ]);

        // 3. Mapeamos a Dominio
        $domain = DocumentMapper::toDomain($eloquent);

        // 4. Asserts de integridad
        $this->assertInstanceOf(Document::class, $domain);
        $this->assertEquals($eloquent->id, $domain->getId());
        $this->assertEquals($eloquent->number_serie, $domain->getNumberSerie());
        $this->assertEquals($eloquent->operation, $domain->getOperation());
        $this->assertEquals($eloquent->total, $domain->getTotal());
        $this->assertEquals($eloquent->external_reference, $domain->getExternalReference());
        $this->assertEquals($eloquent->created_by, $domain->getCreatedBy());
        
        // Verificamos que los IDs de relaciones se mantengan
        $this->assertEquals($eloquent->partner_id, $domain->getPartnerId());
        $this->assertEquals($eloquent->document_type_id, $domain->getDocumentTypeId());
    }

    /**
     * Verifica la simetría del Mapper: Eloquent -> Domain -> Primitives (for Storage)
     */
    public function test_mapper_symmetry_persistence(): void
    {
        $company = \App\Models\Company::factory()->create();
        $user = \App\Models\User::factory()->create();

        $eloquent = EloquentDocument::factory()->make([
            'id' => 999,
            'company_id' => $company->id,
            'created_by' => $user->id,
        ]);
        $domain = DocumentMapper::toDomain($eloquent);
        
        $primitives = $domain->toPrimitives();

        // Campos esenciales para la persistencia
        $this->assertArrayHasKey('partner_id', $primitives);
        $this->assertArrayHasKey('operation', $primitives);
        $this->assertArrayHasKey('total', $primitives);
        $this->assertArrayHasKey('created_by', $primitives);
        
        // Verificamos simetría
        $this->assertEquals($eloquent->created_by, $primitives['created_by']);
        $this->assertEquals($eloquent->company_id, $primitives['company_id']);
    }
}

<?php

namespace Tests\Feature;

use App\Models\DocumentType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DocumentTypeFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_filters_document_types_by_module()
    {
        $user = User::factory()->create();

        DocumentType::create([
            'name' => 'Factura Venta',
            'code' => 'INV',
            'module' => 'SALES',
            'settings' => ['affects_stock' => true],
            'is_active' => true,
            'sort_order' => 1,
        ]);

        DocumentType::create([
            'name' => 'Factura Compra',
            'code' => 'PINV',
            'module' => 'PURCHASES',
            'settings' => ['affects_stock' => true],
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $response = $this->actingAs($user)->getJson('/api/document-types?module=SALES');

        $response->assertStatus(200);
        $response->assertJsonCount(1, 'document_types');
        $response->assertJsonPath('document_types.0.name', 'Factura Venta');
    }
}

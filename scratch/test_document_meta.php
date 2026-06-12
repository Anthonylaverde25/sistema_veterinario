<?php

use App\Domain\Entities\Document\Document;
use App\Domain\Entities\Document\DTOs\CreateDocumentData;
use App\Domain\Interfaces\Document\DocumentRepositoryInterface;
use App\Models\Company;
use App\Models\Currency;
use App\Models\DocumentType;
use App\Models\Partner;
use App\Models\User;
use App\Services\Admin\TenantResolverService;

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Resolve tenant connection
/** @var TenantResolverService $resolver */
$resolver = app(TenantResolverService::class);
$resolver->setTenantConnection('http://localhost:5173');

echo "--- START DOCUMENT META TEST ---\n\n";

try {
    $company = Company::first();
    $user = User::first();
    $partner = Partner::where('company_id', $company->id)->first();
    $currency = Currency::first();
    $docType = DocumentType::where('module', 'SALES')->first();

    if (! $company || ! $user || ! $partner || ! $currency || ! $docType) {
        throw new \Exception('Missing seed data (companies, users, partners, currencies, or docTypes).');
    }

    $metaPayload = [
        'cajero' => [
            'dni' => 'LEG-777',
            'name' => 'Juan Perez',
        ],
    ];

    $linesData = [
        [
            'name' => 'Test Item',
            'quantity' => 1.0,
            'unit_price' => 100.0,
            'discount_percentage' => 0.0,
            'tax_rates' => [],
        ],
    ];

    $dto = new CreateDocumentData(
        company_id: $company->id,
        document_type_code: $docType->code,
        item_type: 'product',
        partner_id: $partner->id,
        issue_date: now()->format('Y-m-d'),
        lines: $linesData,
        created_by: $user->id,
        currency_id: $currency->id,
        meta: $metaPayload
    );

    /** @var DocumentRepositoryInterface $repo */
    $repo = app(DocumentRepositoryInterface::class);

    // Create the document entity
    $entity = Document::create($dto);
    echo "Creating document with meta payload...\n";
    $createdEntity = $repo->create($entity);

    // Assert meta was saved
    $docId = $createdEntity->getId();
    echo "Document created with ID: {$docId}\n";

    // Retrieve again from repo
    $retrievedEntity = $repo->show($docId);
    $metaRetrieved = $retrievedEntity->getMeta();

    echo 'Retrieved meta: '.json_encode($metaRetrieved)."\n";

    if (is_array($metaRetrieved) && isset($metaRetrieved['cajero']['dni']) && $metaRetrieved['cajero']['dni'] === 'LEG-777') {
        echo "✅ Success: Document meta saved and retrieved successfully!\n\n";
    } else {
        echo "❌ Fail: Document meta mismatch or empty.\n\n";
    }

    // Clean up
    echo "Cleaning up created document...\n";
    $repo->delete($docId);
    echo "✅ Clean up completed.\n";

} catch (\Throwable $e) {
    echo '❌ CRITICAL EXCEPTION: '.$e->getMessage()."\n";
    echo $e->getTraceAsString()."\n";
}

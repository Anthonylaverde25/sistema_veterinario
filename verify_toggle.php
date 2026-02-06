<?php

namespace Tests\Simulation;

require __DIR__ . '/vendor/autoload.php';

use App\Application\Family\Services\FamilyService;
use App\Models\Family;
use Illuminate\Contracts\Console\Kernel;

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

// Simulate
try {
    // 1. Check if any family exists
    $family = Family::first();

    if (!$family) {
        echo "No families found. Please seed the database first.\n";
        exit(1);
    }

    echo "Found Family ID: {$family->id}, Initial Status: " . ($family->is_active ? 'Active' : 'Inactive') . "\n";

    // 2. Resolve the FamilyService from container
    $service = $app->make(FamilyService::class);

    // 3. Toggle
    echo "Toggling status via Service...\n";
    $result = $service->toggleStatus($family->id);

    // 4. Verify
    $family->refresh();
    echo "New Status: " . ($family->is_active ? 'Active' : 'Inactive') . "\n";

    if ($result) {
        echo "Toggle successful!\n";
    } else {
        echo "Toggle returned false (failure).\n";
    }

    // Toggle back to clean up state
    $service->toggleStatus($family->id);
    echo "Toggled back to original state.\n";

} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
}

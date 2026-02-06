<?php

namespace Tests\Simulation;

require __DIR__ . '/vendor/autoload.php';

use App\Application\Stores\Services\StoreService;
use App\Domain\Entities\Stores\Store;
use Illuminate\Contracts\Console\Kernel;

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

// Simulate
try {
    // 1. Check if any store exists
    // Since we don't know the exact namespace for Eloquent model if it differs from Entity,
    // let's assume App\Models\Store based on previous patterns.
    $store = \App\Models\Store::first();

    if (!$store) {
        echo "No stores found. Please seed the database first.\n";
        exit(1);
    }

    echo "Found Store ID: {$store->id}, Initial Status: " . ($store->is_active ? 'Active' : 'Inactive') . "\n";

    // 2. Resolve the StoreService from container
    $service = $app->make(StoreService::class);

    // 3. Toggle
    echo "Toggling status via Service...\n";
    $result = $service->toggleStatus($store->id);

    // 4. Verify
    $store->refresh();
    echo "New Status: " . ($store->is_active ? 'Active' : 'Inactive') . "\n";

    if ($result) {
        echo "Toggle successful!\n";
    } else {
        echo "Toggle returned false (failure).\n";
    }

    // Toggle back to clean up state
    $service->toggleStatus($store->id);
    echo "Toggled back to original state.\n";

} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
}

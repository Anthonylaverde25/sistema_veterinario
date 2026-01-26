<?php

use App\Models\User;
use App\Models\Company;

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// 1. Check raw DB data
$userEmail = 'superadmin@example.com';
$user = User::where('email', $userEmail)->first();

echo "User ID: " . $user->id . "\n";
echo "Active Company ID (Raw): " . var_export($user->active_company_id, true) . "\n";

// 2. Check Relationship
$userWithRelation = User::with('activeCompany')->where('email', $userEmail)->first();
echo "Active Company Relation Loaded: " . ($userWithRelation->relationLoaded('activeCompany') ? 'Yes' : 'No') . "\n";
echo "Active Company (Relation): " . var_export($userWithRelation->activeCompany, true) . "\n";

// 3. Check Entity Mapping
$entity = $userWithRelation->toEntity();
echo "Entity Active Company ID: " . var_export($entity->getActiveCompanyId(), true) . "\n";
echo "Entity Active Company: " . var_export($entity->getActiveCompany(), true) . "\n";

// 4. Check available companies
$companies = Company::all();
echo "Total Companies: " . $companies->count() . "\n";
foreach ($companies as $c) {
    echo "Company: {$c->id} - {$c->name}\n";
}

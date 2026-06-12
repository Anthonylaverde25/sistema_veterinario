<?php

use App\Application\Auth\UseCases\LoginUseCase;
use App\Models\Company;
use App\Models\Employee;
use App\Models\Role;
use App\Models\User;
use App\Services\Admin\TenantResolverService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Resolve tenant connection
/** @var TenantResolverService $resolver */
$resolver = app(TenantResolverService::class);
$resolver->setTenantConnection('http://localhost:5173');

echo "--- START LOGIN TEST ---\n\n";

try {
    // 1. Setup Test Data
    $roleTerminal = Role::where('code', 'terminal_pos')->first();
    if (! $roleTerminal) {
        throw new \Exception("Role 'terminal_pos' not found. Make sure you ran RoleSeeder.");
    }

    $company = Company::first();
    if (! $company) {
        throw new \Exception('No companies found.');
    }

    // Create a terminal user
    $terminalUser = User::updateOrCreate(
        ['email' => 'terminaltest@example.com'],
        [
            'name' => 'Terminal 01',
            'last_name' => 'POS',
            'email' => 'terminaltest@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $roleTerminal->id,
            'siglas' => 'TPA',
            'color' => '#123456',
            'status' => 'active',
            'active_company_id' => $company->id,
        ]
    );
    $terminalUser->companies()->sync([$company->id]);

    // Create an employee (cashier)
    $cashierEmployee = Employee::updateOrCreate(
        ['company_id' => $company->id, 'document_number' => 'LEG-777'],
        [
            'first_name' => 'Juan',
            'last_name' => 'Perez',
            'document_type' => 'DNI',
            'hire_date' => now(),
            'status' => 'active',
        ]
    );

    // Associate cashier with terminal user
    $terminalUser->authorizedEmployees()->sync([$cashierEmployee->id]);

    /** @var LoginUseCase $useCase */
    $useCase = app(LoginUseCase::class);

    // TEST 1: Standard Super Admin Login
    echo "TEST 1: Logging in as superadmin...\n";
    $res1 = $useCase->execute('superadmin@example.com', '123456789');
    if (isset($res1['token']) && isset($res1['user'])) {
        echo "✅ Success: Superadmin logged in, token generated.\n\n";
    } else {
        echo "❌ Fail: Superadmin login failed.\n\n";
    }

    // TEST 2: Terminal POS Login without Legajo (Challenge)
    echo "TEST 2: Logging in as terminal_pos without legajo...\n";
    $res2 = $useCase->execute('terminaltest@example.com', 'password123');
    if (isset($res2['requires_legajo']) && $res2['requires_legajo'] === true) {
        echo "✅ Success: Terminal login triggered legajo challenge.\n\n";
    } else {
        echo "❌ Fail: Terminal login did not trigger challenge.\n\n";
    }

    // TEST 3: Terminal POS Login with Invalid Legajo
    echo "TEST 3: Logging in as terminal_pos with invalid legajo...\n";
    try {
        $useCase->execute('terminaltest@example.com', 'password123', 'INVALID-LEG');
        echo "❌ Fail: Login succeeded with invalid legajo.\n\n";
    } catch (ValidationException $e) {
        echo '✅ Success: Failed as expected. Error: '.json_encode($e->errors())."\n\n";
    }

    // TEST 4: Terminal POS Login with Valid Legajo
    echo "TEST 4: Logging in as terminal_pos with valid legajo 'LEG-777'...\n";
    $res4 = $useCase->execute('terminaltest@example.com', 'password123', 'LEG-777');
    if (isset($res4['token']) && isset($res4['user']) && isset($res4['cashier'])) {
        echo '✅ Success: Logged in, cashier details: '.json_encode($res4['cashier'])."\n\n";
    } else {
        echo "❌ Fail: Terminal login with legajo failed.\n\n";
    }

    // Clean up
    $terminalUser->authorizedEmployees()->detach();
    $terminalUser->delete();
    $cashierEmployee->delete();

    echo "--- ALL TESTS FINISHED SUCCESSFULLY ---\n";

} catch (\Throwable $e) {
    echo '❌ CRITICAL EXCEPTION: '.$e->getMessage()."\n";
    echo $e->getTraceAsString()."\n";
}

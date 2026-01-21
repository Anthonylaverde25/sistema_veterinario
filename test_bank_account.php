<?php

// Quick test script to verify BankAccount module functionality
// Run with: php test_bank_account.php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Application\BankAccounts\UseCases\service\BankAccountService;
use App\Domain\Entities\BankAccounts\DTOs\CreateBankAccountData;
use App\Domain\Entities\BankAccounts\DTOs\UpdateBankAccountData;

echo "=== BankAccount Module Test ===" . PHP_EOL . PHP_EOL;

try {
    $service = app(BankAccountService::class);

    // Test 1: List bank accounts
    echo "1. Testing LIST (index)..." . PHP_EOL;
    $bankAccounts = $service->index(5);
    echo "   ✓ Found {$bankAccounts->total()} bank accounts" . PHP_EOL;
    echo "   First account: " . ($bankAccounts->count() > 0 ? $bankAccounts->first()->getName() : 'None') . PHP_EOL . PHP_EOL;

    // Test 2: Show a specific bank account
    if ($bankAccounts->count() > 0) {
        echo "2. Testing SHOW..." . PHP_EOL;
        $firstBankAccount = $bankAccounts->first();
        $shown = $service->show($firstBankAccount->getId());
        echo "   ✓ Retrieved: {$shown->getName()}" . PHP_EOL;
        echo "   Account Holder: {$shown->getAccountHolder()}" . PHP_EOL;
        echo "   Account Number: {$shown->getAccountNumber()}" . PHP_EOL . PHP_EOL;
    }

    // Test 3: Create a new bank account
    echo "3. Testing CREATE..." . PHP_EOL;
    $createData = new CreateBankAccountData(
        name: 'Test Bank Account',
        accountHolder: 'Test Holder',
        accountNumber: 'TEST' . time(),
        swift: 'TESTSWIF'
    );
    $created = $service->create($createData);
    echo "   ✓ Created bank account ID: {$created->getId()}" . PHP_EOL;
    echo "   Name: {$created->getName()}" . PHP_EOL . PHP_EOL;

    // Test 4: Update the bank account
    echo "4. Testing UPDATE..." . PHP_EOL;
    $updateData = new UpdateBankAccountData(
        name: 'Updated Test Bank',
        accountHolder: 'Updated Holder',
        accountNumber: 'TEST' . time(),
        swift: 'UPDTSWIF'
    );
    $updated = $service->update($created->getId(), $updateData);
    echo "   ✓ Updated bank account: {$updated->getName()}" . PHP_EOL;
    echo "   New SWIFT: {$updated->getSwift()}" . PHP_EOL . PHP_EOL;

    // Test 5: Delete the bank account
    echo "5. Testing DELETE..." . PHP_EOL;
    $deleted = $service->delete($created->getId());
    echo "   ✓ Deleted: " . ($deleted ? 'Success' : 'Failed') . PHP_EOL . PHP_EOL;

    echo "=== All tests passed! ✓ ===" . PHP_EOL;

} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . PHP_EOL;
    echo "File: " . $e->getFile() . ":" . $e->getLine() . PHP_EOL;
    echo $e->getTraceAsString() . PHP_EOL;
    exit(1);
}

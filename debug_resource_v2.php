<?php

use App\Models\User;
use App\Http\Resources\Auth\AuthResource;
use Illuminate\Http\Request;

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$userEmail = 'superadmin@example.com';
$userModel = User::with(['role', 'activeCompany'])->where('email', $userEmail)->first();
$userEntity = $userModel->toEntity();

$resource = new AuthResource([
    'user' => $userEntity,
    'token' => 'dummy_token'
]);

$json = json_encode($resource->toArray(new Request()), JSON_PRETTY_PRINT);
echo $json . "\n";

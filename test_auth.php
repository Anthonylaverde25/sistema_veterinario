<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$user = \App\Models\User::first();
echo "User: " . $user->email . "\n";

$token = $user->createToken('test')->plainTextToken;

$req = \Illuminate\Http\Request::create('/api/pos/auth/launch-token', 'GET');
$req->headers->set('Authorization', 'Bearer ' . $token);

$res = $kernel->handle($req);
echo "Launch Token Response:\n" . $res->getContent() . "\n";

$data = json_decode($res->getContent(), true);
$lt = $data['data']['launch_token'] ?? null;

if ($lt) {
    $req2 = \Illuminate\Http\Request::create('/api/pos/auth/authenticate', 'POST', ['launch_token' => $lt]);
    $res2 = $kernel->handle($req2);
    echo "Authenticate Response:\n" . $res2->getContent() . "\n";
} else {
    echo "No launch token generated\n";
}

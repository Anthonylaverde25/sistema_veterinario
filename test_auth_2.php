<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$req2 = \Illuminate\Http\Request::create('/api/pos/auth/authenticate', 'POST', ['launch_token' => 'invalid']);
$req2->headers->set('X-Frontend-Url', 'http://127.0.0.1:3000'); // or just '127.0.0.1'
$res2 = $kernel->handle($req2);
echo "Authenticate Response:\n" . $res2->getContent() . "\n";

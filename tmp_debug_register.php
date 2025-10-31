<?php

require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

// Build a request like the test
$request = Illuminate\Http\Request::create('/api/register', 'POST', [
    'name' => 'DebugUser',
    'email' => 'debuguser@example.com',
    'password' => 'secret123',
    'password_confirmation' => 'secret123',
]);

try {
    $response = $kernel->handle($request);
    echo "HTTP/" . $response->getStatusCode() . PHP_EOL;
    echo $response->getContent() . PHP_EOL;
} catch (\Throwable $e) {
    echo get_class($e) . ': ' . $e->getMessage() . PHP_EOL;
    echo "Trace:\n" . $e->getTraceAsString() . PHP_EOL;
}

// Terminate kernel
$kernel->terminate($request, $response ?? null);

<?php
// Set up Laravel
require_once __DIR__ . '/bootstrap/app.php';
$app = require_once __DIR__ . '/bootstrap/app.php';

$app->make(\Illuminate\Contracts\Http\Kernel::class)->bootstrap();

// Create a test request
$request = \Illuminate\Http\Request::create('/checkout/shipping', 'GET');
$request->setUserResolver(function () {
    return null;
});

// Add session
$sessionId = 'test_' . uniqid();
session_id($sessionId);
session_start();
$_SESSION['auth_id'] = 2; // Customer 2 who has items in cart

$request->setLaravelSession(new \Illuminate\Session\Store(
    'file',
    new \Illuminate\Session\FileSessionHandler(
        new \Illuminate\Filesystem\Filesystem(),
        storage_path('framework/sessions')
    ),
    $sessionId
));

// Create and run the controller
$controller = $app->make(\App\Http\Controllers\OrderController::class);
try {
    $response = $controller->shippingForm($request);
    echo "Success! Response type: " . get_class($response) . "\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
    echo "\nFull trace:\n";
    echo $e->getTraceAsString();
}

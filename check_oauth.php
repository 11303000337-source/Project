<?php

// Bootstrap Laravel
require_once __DIR__ . '/bootstrap/app.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Now check the configuration
$config = config('services.google');

echo "\n=== Google OAuth Configuration Test ===\n\n";

$clientId = $config['client_id'] ?? null;
$clientSecret = $config['client_secret'] ?? null;
$redirect = $config['redirect'] ?? null;

echo "✓ Client ID: " . ($clientId && strpos($clientId, 'YOUR_') === false ? "CONFIGURED ✅" : "NOT SET ⚠️") . "\n";
echo "✓ Client Secret: " . ($clientSecret && strpos($clientSecret, 'YOUR_') === false ? "CONFIGURED ✅" : "NOT SET ⚠️") . "\n";
echo "✓ Redirect URL: " . ($redirect ? $redirect : "NOT SET ⚠️") . "\n\n";

$isReady = $clientId && $clientSecret && strpos($clientId, 'YOUR_') === false && strpos($clientSecret, 'YOUR_') === false;
echo "Status: " . ($isReady ? "✅ READY TO USE" : "⚠️ NEEDS CONFIGURATION") . "\n\n";

if (!$isReady) {
    echo "Next Steps:\n";
    echo "1. Go to https://console.cloud.google.com\n";
    echo "2. Create OAuth 2.0 credentials\n";
    echo "3. Add redirect URI: http://localhost/auth/social/callback/google\n";
    echo "4. Copy Client ID and Secret\n";
    echo "5. Update .env file with GOOGLE_CLIENT_ID and GOOGLE_CLIENT_SECRET\n";
}
?>

<?php
$config = include 'config/services.php';

echo "Google OAuth Configuration Test:\n";
echo "================================\n\n";

$clientId = $config['google']['client_id'] ?? null;
$clientSecret = $config['google']['client_secret'] ?? null;
$redirect = $config['google']['redirect'] ?? null;

echo "Client ID: " . ($clientId ? (strpos($clientId, 'YOUR_') === false ? "✅ CONFIGURED" : "⚠️ NOT SET (placeholder)") : "❌ MISSING") . "\n";
echo "Client Secret: " . ($clientSecret ? (strpos($clientSecret, 'YOUR_') === false ? "✅ CONFIGURED" : "⚠️ NOT SET (placeholder)") : "❌ MISSING") . "\n";
echo "Redirect URL: $redirect\n\n";

$isReady = $clientId && $clientSecret && strpos($clientId, 'YOUR_') === false;
echo "Overall Status: " . ($isReady ? "✅ READY TO USE" : "⚠️ NEEDS CONFIGURATION") . "\n";
?>

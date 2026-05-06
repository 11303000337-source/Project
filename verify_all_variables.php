<?php
$controllers = [
    'shippingForm' => ['file' => 'app/Http/Controllers/OrderController.php', 'view' => 'orders.shipping'],
    'paymentForm' => ['file' => 'app/Http/Controllers/OrderController.php', 'view' => 'orders.payment'],
    'reviewOrder' => ['file' => 'app/Http/Controllers/OrderController.php', 'view' => 'orders.review'],
];

$views = [
    'orders.shipping' => 'resources/views/orders/shipping.blade.php',
    'orders.payment' => 'resources/views/orders/payment.blade.php',
    'orders.review' => 'resources/views/orders/review.blade.php',
];

echo "=== CHECKING VARIABLE PASSING ===\n\n";

// Check controller methods
$controller = file_get_contents(__DIR__ . '/app/Http/Controllers/OrderController.php');

foreach ($controllers as $method => $info) {
    echo "Method: $method()\n";
    echo "  View: {$info['view']}\n";
    
    // Find the method
    if (preg_match("/public function $method.*?return view\(['\"]" . str_replace('.', '[\'\".]', $info['view']) . "['\"].*?\);/s", $controller, $matches)) {
        $methodCode = $matches[0];
        
        // Check if $sellerGroups is in compact
        if ($info['view'] === 'orders.shipping' || $info['view'] === 'orders.review') {
            if (strpos($methodCode, "'sellerGroups'") !== false || strpos($methodCode, '"sellerGroups"') !== false) {
                echo "  ✓ PASS: Passes \$sellerGroups\n";
            } else {
                echo "  ✗ FAIL: Does NOT pass \$sellerGroups\n";
            }
        }
        
        // Check for $order in payment
        if ($info['view'] === 'orders.payment') {
            if (strpos($methodCode, "'order'") !== false || strpos($methodCode, '"order"') !== false) {
                echo "  ✓ PASS: Passes \$order\n";
            } else {
                echo "  ✗ FAIL: Does NOT pass \$order\n";
            }
        }
    }
}

echo "\n=== CHECKING VIEW USAGE ===\n\n";

// Check views for variable usage
foreach ($views as $viewName => $viewPath) {
    echo "View: $viewName\n";
    $content = file_get_contents(__DIR__ . '/' . $viewPath);
    
    // Check for $sellerGroups
    $sellerGroupsCount = substr_count($content, '$sellerGroups');
    if ($sellerGroupsCount > 0) {
        echo "  Uses \$sellerGroups: $sellerGroupsCount times\n";
    }
    
    // Check for $order
    $orderCount = substr_count($content, '$order');
    if ($orderCount > 0) {
        echo "  Uses \$order: $orderCount times\n";
    }
}

echo "\n=== SUMMARY ===\n";
echo "✓ All checks completed\n";
echo "If error persists:\n";
echo "1. Clear browser cache\n";
echo "2. Run: php artisan view:clear && php artisan config:cache\n";
echo "3. Restart server\n";

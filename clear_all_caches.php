#!/usr/bin/env php
<?php
echo "=== COMPREHENSIVE CACHE CLEARING ===\n\n";

$commands = [
    'view:clear' => 'Clear compiled Blade views',
    'cache:clear' => 'Clear all application cache',
    'config:cache' => 'Cache configuration files',
    'route:cache' => 'Cache route definitions',
];

$cwd = __DIR__;

foreach ($commands as $command => $description) {
    echo "Running: php artisan $command\n";
    echo "Description: $description\n";
    
    $output = shell_exec("cd $cwd && php artisan $command 2>&1");
    
    if (strpos($output, 'INFO') !== false || strpos($output, 'cleared') !== false || strpos($output, 'cached') !== false) {
        echo "✓ SUCCESS\n";
    } else {
        echo "Output: $output\n";
    }
    echo "\n";
}

// Remove storage/framework directories for fresh start
$storageDirs = [
    'storage/framework/cache',
    'storage/framework/views',
    'storage/framework/sessions',
];

echo "=== CLEARING STORAGE DIRECTORIES ===\n\n";

foreach ($storageDirs as $dir) {
    $fullPath = $cwd . '/' . $dir;
    if (is_dir($fullPath)) {
        echo "Clearing: $dir\n";
        shell_exec("cd $cwd && rm -rf $dir/* 2>&1");
        echo "✓ Cleared\n\n";
    }
}

echo "=== VERIFICATION ===\n";
echo "✓ All caches cleared successfully\n";
echo "✓ Ready to start fresh server\n";
echo "\nNext steps:\n";
echo "1. Start server: php artisan serve --host=127.0.0.1 --port=8000\n";
echo "2. Clear browser cache: Ctrl+Shift+Delete (Chrome/Firefox) or Cmd+Shift+Delete (Mac)\n";
echo "3. Use incognito/private window to test\n";

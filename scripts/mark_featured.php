<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$db = $app->make('db');
$db->table('items')->where('items_id',1)->update(['is_featured'=>1]);
echo "Updated item 1 to featured\n";
$featured = $db->table('items')->where('is_featured',1)->pluck('items_id')->toArray();
print_r($featured);

<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$db = $app->make('db');
$item = $db->table('items')->orderBy('created_at','desc')->first();
echo "ITEM:\n";
print_r($item);
echo "\nIMAGES:\n";
print_r($db->table('item_images')->where('item_id', $item->items_id)->pluck('image_url')->toArray());

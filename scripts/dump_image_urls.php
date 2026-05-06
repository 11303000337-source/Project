<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$db = $app->make('db');
$item = $db->table('items')->orderBy('created_at','desc')->first();
$images = $db->table('item_images')->where('item_id', $item->items_id)->pluck('image_url')->toArray();
if (!empty($item->image_path) && !in_array($item->image_path, $images)) array_unshift($images, $item->image_path);
foreach ($images as $img) {
    $img = str_replace('\\','/',$img);
    if (preg_match('#^https?://#', $img)) {
        echo "URL: $img\n";
    } else {
        echo "URL: " . asset('storage/' . ltrim($img,'/')) . "\n";
    }
}

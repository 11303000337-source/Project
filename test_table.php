<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

try {
    $result = DB::select('SELECT * FROM seller_timeslots WHERE seller_id = 1 AND available = 1 ORDER BY date ASC, time ASC');
    echo 'Query successful!' . PHP_EOL;
    echo 'Records found: ' . count($result) . PHP_EOL;
    echo 'Status: The seller_timeslots table exists and is accessible.' . PHP_EOL;
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage() . PHP_EOL;
}

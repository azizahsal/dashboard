<?php
require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Simulasi request getRmLevelData
$result = DB::table('tb_rmlevel')
    ->where('MaterialName', DB::table('tb_rmlevel')->value('MaterialName'))
    ->get();

echo "Sample data:\n";
print_r($result->first());
echo "\nTotal: " . $result->count() . "\n";

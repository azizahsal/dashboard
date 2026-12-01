<?php
require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$svc = app(App\Services\AccessToMysqlSyncService::class);
$ref = new ReflectionClass($svc);
$prop = $ref->getProperty('accessConnection');
$prop->setAccessible(true);
$conn = $prop->getValue($svc);

$stmt = $conn->query('SELECT TOP 1 * FROM [RMLevel]');
$row = $stmt->fetch(PDO::FETCH_ASSOC);
echo "Nama kolom & sample data:\n";
print_r($row);

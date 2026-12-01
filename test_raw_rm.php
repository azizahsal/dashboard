<?php
require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$svc = app(App\Services\AccessToMysqlSyncService::class);
$ref = new ReflectionClass($svc);
$prop = $ref->getProperty('accessConnection');
$prop->setAccessible(true);
$conn = $prop->getValue($svc);

$stmt = $conn->query('SELECT TOP 3 * FROM [RMLevel]');
$rows = $stmt->fetchAll(PDO::FETCH_NUM);
echo "RAW rows dari Access (FETCH_NUM):\n";
print_r($rows);

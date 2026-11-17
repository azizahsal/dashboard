<?php
require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$svc = app(App\Services\AccessToMysqlSyncService::class);
$ref = new ReflectionClass($svc);
$prop = $ref->getProperty('accessConnection');
$prop->setAccessible(true);
$conn = $prop->getValue($svc);
$stmt = $conn->query('SELECT COUNT(*) as total FROM [RMLevel]');
$result = $stmt->fetch();
echo "Total rows di Access RMLevel: " . $result['total'] . "\n";

$stmt2 = $conn->query('SELECT * FROM [RMLevel] LIMIT 1');
$row = $stmt2->fetch();
echo "Sample row:\n";
print_r($row);

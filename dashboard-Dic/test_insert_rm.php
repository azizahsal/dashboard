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

$columnMapping = [
    0  => 'Date',
    1  => 'Form',
    2  => 'Type',
    3  => 'ProductCode',
    4  => 'ProductName',
    5  => 'Unit',
    6  => 'Stock',
    7  => 'MinUse',
    8  => 'MaxUse',
    9  => 'AvgUse',
    10 => 'Reserved',
    11 => 'OS',
];

$dataToUpsert = [];
foreach ($rows as $row) {
    $mappedRow = [];
    foreach ($columnMapping as $accessIndex => $mysqlColumn) {
        $mappedRow[$mysqlColumn] = $row[$accessIndex] ?? null;
    }
    $dataToUpsert[] = $mappedRow;
}

echo "dataToUpsert count: " . count($dataToUpsert) . "\n";
echo "Sample row:\n";
print_r($dataToUpsert[0]);

// Coba insert langsung
try {
    Illuminate\Support\Facades\DB::table('tb_rmlevel')->insert($dataToUpsert);
    echo "INSERT OK!\n";
    echo "Count di DB: " . Illuminate\Support\Facades\DB::table('tb_rmlevel')->count() . "\n";
} catch (\Exception $e) {
    echo "INSERT ERROR: " . $e->getMessage() . "\n";
}

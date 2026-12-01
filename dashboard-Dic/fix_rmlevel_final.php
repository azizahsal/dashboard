<?php
require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$f = 'app/Services/AccessToMysqlSyncService.php';
$c = file_get_contents($f);

// Fix 1: Hapus id_rmlevel dari column_mapping
$old = "'RMLevel' => [
                'access_table'   => 'RMLevel',
                'mysql_table'    => 'tb_rmlevel',
                'unique_key'     => 'id_rmlevel',
                'column_mapping' => [
                    0  => 'id_rmlevel',
                    1  => 'Date',
                    2  => 'Form',
                    3  => 'Type',
                    4  => 'ProductCode',
                    5  => 'ProductName',
                    6  => 'Unit',
                    7  => 'Stock',
                    8  => 'MinUse',
                    9  => 'MaxUse',
                    10 => 'AvgUse',
                    11 => 'Reserved',
                    12 => 'OS',
                ]
            ],";

$new = "'RMLevel' => [
                'access_table'   => 'RMLevel',
                'mysql_table'    => 'tb_rmlevel',
                'unique_key'     => 'id_rmlevel',
                'column_mapping' => [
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
                ]
            ],";

$replaced = str_replace($old, $new, $c);
if ($replaced === $c) {
    echo "WARNING: mapping tidak ditemukan, cek manual!\n";
} else {
    file_put_contents($f, $replaced);
    echo "Fix 1 OK: column_mapping updated\n";
}

// Fix 2: Tambah RMLevel ke kondisi TRUNCATE
$c2 = file_get_contents($f);
$old2 = "if (\$tableName === 'MonthlyStock') {";
$new2 = "if (\$tableName === 'MonthlyStock' || \$tableName === 'RMLevel') {";
$replaced2 = str_replace($old2, $new2, $c2);
if ($replaced2 === $c2) {
    echo "WARNING: kondisi truncate tidak ditemukan, cek manual!\n";
} else {
    file_put_contents($f, $replaced2);
    echo "Fix 2 OK: truncate condition updated\n";
}

<?php
$f = file_get_contents('app/Services/AccessToMysqlSyncService.php');

$old = "                        'RMLevel' => [
                'access_table' => 'RMLevel',
                'mysql_table'  => 'tb_rmlevel',
                'unique_key'   => 'id_rmlevel',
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

$new = "            'RMLevel' => [
                'access_table' => 'RMLevel',
                'mysql_table'  => 'tb_rmlevel',
                'unique_key'   => 'id_rmlevel',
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

$replaced = str_replace($old, $new, $f);
if ($replaced === $f) {
    echo "WARNING: tidak ditemukan, coba cara lain\n";
    // Cara lain: regex
    $replaced = preg_replace(
        "/'RMLevel'\s*=>\s*\[.*?'column_mapping'\s*=>\s*\[.*?\]\s*\],/s",
        $new,
        $f
    );
    if ($replaced === $f) {
        echo "WARNING: regex juga gagal!\n";
    } else {
        file_put_contents('app/Services/AccessToMysqlSyncService.php', $replaced);
        echo "OK via regex\n";
    }
} else {
    file_put_contents('app/Services/AccessToMysqlSyncService.php', $replaced);
    echo "OK: RMLevel mapping fixed\n";
}

// Fix truncate
$f2 = file_get_contents('app/Services/AccessToMysqlSyncService.php');
$old2 = "if (\$tableName === 'MonthlyStock') {";
$new2 = "if (\$tableName === 'MonthlyStock' || \$tableName === 'RMLevel') {";
$replaced2 = str_replace($old2, $new2, $f2);
if ($replaced2 === $f2) {
    echo "WARNING: truncate condition tidak ditemukan!\n";
} else {
    file_put_contents('app/Services/AccessToMysqlSyncService.php', $replaced2);
    echo "OK: truncate condition updated\n";
}

<?php
$f = file_get_contents('app/Services/AccessToMysqlSyncService.php');

// Cek posisi mapping MonthlyStock untuk sisipkan RMLevel setelahnya
$old = "'MonthlyStock' => [
                'access_table'   => 'MonthlyStock',";

if (strpos($f, $old) === false) {
    echo "WARNING: MonthlyStock mapping tidak ditemukan!\n";
    exit;
}

// Cari penutup mapping MonthlyStock
$pos = strpos($f, $old);
// Cari ],  setelah MonthlyStock mapping
$endPos = strpos($f, '];', $pos);
$insertAfter = substr($f, 0, $endPos + 2);
$rest = substr($f, $endPos + 2);

$rmLevelMapping = "
            'RMLevel' => [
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

file_put_contents('app/Services/AccessToMysqlSyncService.php', $insertAfter . $rmLevelMapping . $rest);
echo "OK: RMLevel mapping ditambahkan\n";

// Fix truncate condition
$f2 = file_get_contents('app/Services/AccessToMysqlSyncService.php');
$old2 = "if (\$tableName === 'MonthlyStock') {";
$new2 = "if (\$tableName === 'MonthlyStock' || \$tableName === 'RMLevel') {";
$replaced = str_replace($old2, $new2, $f2);
if ($replaced === $f2) {
    echo "WARNING: truncate condition tidak ditemukan!\n";
} else {
    file_put_contents('app/Services/AccessToMysqlSyncService.php', $replaced);
    echo "OK: truncate condition updated\n";
}

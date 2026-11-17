<?php
$f = file_get_contents('app/Services/AccessToMysqlSyncService.php');
$start = strpos($f, "MonthlyStock'");
// cari dari posisi tableMapping bukan $tables
$start2 = strpos($f, "TRUNCATE");
echo substr($f, $start2 - 50, 200);

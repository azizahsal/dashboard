<?php
$f = file_get_contents('app/Services/AccessToMysqlSyncService.php');
$start = strpos($f, "'MonthlyStock' =>");
echo substr($f, $start, 1200);

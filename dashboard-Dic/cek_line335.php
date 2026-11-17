<?php
$f = file_get_contents('app/Services/AccessToMysqlSyncService.php');
$start = strpos($f, "TRUNCATE");
echo substr($f, $start - 200, 600);

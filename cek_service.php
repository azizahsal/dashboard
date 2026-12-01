<?php
$f = file_get_contents('app/Services/AccessToMysqlSyncService.php');
$start = strpos($f, "tableMapping");
echo substr($f, $start, 500);

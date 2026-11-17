<?php
$f = file_get_contents('app/Services/AccessToMysqlSyncService.php');
$start = strpos($f, "'RMLevel'");
echo substr($f, $start, 600);

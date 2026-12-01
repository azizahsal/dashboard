<?php
$f = file_get_contents('app/Services/AccessToMysqlSyncService.php');
$start = strpos($f, 'array_chunk');
echo substr($f, $start, 400);

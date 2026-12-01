<?php
$f = file_get_contents('resources/views/daily/index.blade.php');
$start = strpos($f, 'loadRmLevelData');
echo substr($f, $start, 400);

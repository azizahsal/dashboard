<?php
$f = file_get_contents('resources/views/daily/partials/charts.blade.php');
$start = strpos($f, 'loadRmFilters');
echo substr($f, $start, 600);

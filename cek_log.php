<?php
$content = file_get_contents('storage/logs/laravel.log');
$lines = explode("\n", $content);
$lines = array_reverse($lines);
$count = 0;
foreach ($lines as $line) {
    if (strpos($line, 'RMLevel') !== false || strpos($line, 'rmlevel') !== false || strpos($line, 'ERROR') !== false) {
        echo $line . "\n";
        $count++;
        if ($count >= 20) break;
    }
}

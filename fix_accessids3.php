<?php
$f = file_get_contents('app/Services/AccessToMysqlSyncService.php');

// Cari dan replace pakai regex
$pattern = '/(\$accessIds\[\]\s*=\s*\$mappedRow\[\$uniqueKey\];)/';
$replacement = '// Skip accessIds untuk RMLevel karena id auto increment
    if ($tableName !== \'RMLevel\') {
        $accessIds[] = $mappedRow[$uniqueKey];
    }';

$replaced = preg_replace($pattern, $replacement, $f);
if ($replaced === $f || $replaced === null) {
    echo "WARNING: regex gagal!\n";
    // Tampilkan baris sekitar accessIds
    $lines = explode("\n", $f);
    foreach ($lines as $i => $line) {
        if (strpos($line, 'accessIds[]') !== false) {
            echo "Line " . ($i+1) . ": " . $line . "\n";
        }
    }
} else {
    file_put_contents('app/Services/AccessToMysqlSyncService.php', $replaced);
    echo "OK: fix done\n";
}

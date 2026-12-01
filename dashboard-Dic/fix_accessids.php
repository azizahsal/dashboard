<?php
$f = file_get_contents('app/Services/AccessToMysqlSyncService.php');

$old = '    $accessIds[]    = $mappedRow[$uniqueKey];
    $dataToUpsert[] = $mappedRow;';

$new = '    // Skip accessIds untuk table yang pakai TRUNCATE (id auto increment)
    if ($tableName !== \'RMLevel\') {
        $accessIds[] = $mappedRow[$uniqueKey];
    }
    $dataToUpsert[] = $mappedRow;';

$replaced = str_replace($old, $new, $f);
if ($replaced === $f) {
    echo "WARNING: tidak ditemukan!\n";
} else {
    file_put_contents('app/Services/AccessToMysqlSyncService.php', $replaced);
    echo "OK: accessIds fix done\n";
}

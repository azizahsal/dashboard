<?php
$f = file_get_contents('app/Services/AccessToMysqlSyncService.php');

$old = '    // ✅ HAPUS composite key - ID di server sudah unik (include SLoc)
    // TIDAK perlu tambah SLoc lagi

    $accessIds[]    = $mappedRow[$uniqueKey];
    $dataToUpsert[] = $mappedRow;';

$new = '    // ✅ HAPUS composite key - ID di server sudah unik (include SLoc)
    // TIDAK perlu tambah SLoc lagi

    // Skip accessIds untuk RMLevel karena id_rmlevel auto increment
    if ($tableName !== \'RMLevel\') {
        $accessIds[] = $mappedRow[$uniqueKey];
    }
    $dataToUpsert[] = $mappedRow;';

$replaced = str_replace($old, $new, $f);
if ($replaced === $f) {
    echo "WARNING: tidak ditemukan!\n";
} else {
    file_put_contents('app/Services/AccessToMysqlSyncService.php', $replaced);
    echo "OK: fix done\n";
}

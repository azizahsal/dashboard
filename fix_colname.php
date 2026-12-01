<?php
$f = file_get_contents('app/Services/AccessToMysqlSyncService.php');

$old = "                    4  => 'ProductName',";
$new = "                    4  => 'MaterialName',";

$replaced = str_replace($old, $new, $f);
if ($replaced === $f) {
    echo "WARNING: tidak ditemukan!\n";
} else {
    file_put_contents('app/Services/AccessToMysqlSyncService.php', $replaced);
    echo "OK: fix done\n";
}

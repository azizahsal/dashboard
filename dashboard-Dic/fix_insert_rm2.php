<?php
$f = file_get_contents('app/Services/AccessToMysqlSyncService.php');

$pattern = '/foreach\s*\(array_chunk\(\$dataToUpsert.*?DB::table\(\$mysqlTable\)->upsert\(\s*\$chunk,\s*\[\$uniqueKey\],\s*\$updateColumns\s*\);/s';

$replacement = 'foreach (array_chunk($dataToUpsert, 500) as $chunkIndex => $chunk) {
                try {
                    if ($tableName === \'RMLevel\') {
                        DB::table($mysqlTable)->insert($chunk);
                    } else {
                        DB::table($mysqlTable)->upsert(
                            $chunk,
                            [$uniqueKey],
                            $updateColumns
                        );
                    }';

$replaced = preg_replace($pattern, $replacement, $f);
if ($replaced === null || $replaced === $f) {
    echo "WARNING: regex gagal!\n";
} else {
    file_put_contents('app/Services/AccessToMysqlSyncService.php', $replaced);
    echo "OK: fix done\n";
}

<?php
$f = file_get_contents('app/Services/AccessToMysqlSyncService.php');

$old = '            foreach (array_chunk($dataToUpsert, 500) as $chunkIndex => $chunk) {
                try {
                    DB::table($mysqlTable)->upsert(
                        $chunk,
                        [$uniqueKey],
                        $updateColumns
                    );';

$new = '            foreach (array_chunk($dataToUpsert, 500) as $chunkIndex => $chunk) {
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

$replaced = str_replace($old, $new, $f);
if ($replaced === $f) {
    echo "WARNING: tidak ditemukan!\n";
} else {
    file_put_contents('app/Services/AccessToMysqlSyncService.php', $replaced);
    echo "OK: fix done\n";
}

<?php
$f = file_get_contents('resources/views/daily/index.blade.php');

$old = '<div class="flex-1 overflow-hidden px-6 py-4">';
$new = '<div class="flex-1 overflow-y-auto px-6 py-4">';

$replaced = str_replace($old, $new, $f);
if ($replaced === $f) {
    echo "WARNING: tidak ditemukan!\n";
} else {
    file_put_contents('resources/views/daily/index.blade.php', $replaced);
    echo "OK: scroll enabled\n";
}

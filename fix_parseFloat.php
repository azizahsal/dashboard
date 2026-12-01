<?php
$f = file_get_contents('resources/views/daily/partials/charts.blade.php');

$old = '    const stock    = data.stock    || [];
    const os       = data.os       || [];
    const reserved = data.reserved || [];
    const maxUse   = data.max_use  || [];
    const avgUse   = data.avg_use  || [];
    const minUse   = data.min_use  || [];';

$new = '    const stock    = (data.stock    || []).map(v => parseFloat(v) || 0);
    const os       = (data.os       || []).map(v => parseFloat(v) || 0);
    const reserved = (data.reserved || []).map(v => parseFloat(v) || 0);
    const maxUse   = (data.max_use  || []).map(v => parseFloat(v) || 0);
    const avgUse   = (data.avg_use  || []).map(v => parseFloat(v) || 0);
    const minUse   = (data.min_use  || []).map(v => parseFloat(v) || 0);';

$replaced = str_replace($old, $new, $f);
if ($replaced === $f) {
    echo "WARNING: tidak ditemukan!\n";
} else {
    file_put_contents('resources/views/daily/partials/charts.blade.php', $replaced);
    echo "OK: fix done\n";
}

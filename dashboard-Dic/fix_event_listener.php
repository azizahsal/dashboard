<?php
// Hapus event listener RM dari charts.blade.php
$f = file_get_contents('resources/views/daily/partials/charts.blade.php');

$old = '// =============================================
// RM FILTER EVENTS
// =============================================
document.getElementById(\'rmTypeSelect\')?.addEventListener(\'change\', loadRmLevelData);
document.getElementById(\'rmNameSelect\')?.addEventListener(\'change\', loadRmLevelData);
document.getElementById(\'resetRmFilters\')?.addEventListener(\'click\', function() {
    document.getElementById(\'rmTypeSelect\').value = \'\';
    document.getElementById(\'rmNameSelect\').value = \'\';
    loadRmLevelData();
});';

$new = '// Event listener RM dipindah ke index.blade.php';

$replaced = str_replace($old, $new, $f);
if ($replaced === $f) {
    echo "WARNING charts: tidak ditemukan!\n";
} else {
    file_put_contents('resources/views/daily/partials/charts.blade.php', $replaced);
    echo "OK: event listener removed dari charts\n";
}

// Tambah event listener RM ke index.blade.php
$f2 = file_get_contents('resources/views/daily/index.blade.php');

$old2 = '// =============================================
// RM FILTER EVENTS
// =============================================';

if (strpos($f2, 'rmTypeSelect') !== false) {
    echo "OK: event listener sudah ada di index\n";
} else {
    $old2 = '// =============================================
// LOAD RM LEVEL DATA
// =============================================';

    $new2 = '// =============================================
// RM FILTER EVENTS
// =============================================
document.getElementById(\'rmTypeSelect\')?.addEventListener(\'change\', loadRmLevelData);
document.getElementById(\'rmNameSelect\')?.addEventListener(\'change\', loadRmLevelData);
document.getElementById(\'resetRmFilters\')?.addEventListener(\'click\', function() {
    document.getElementById(\'rmTypeSelect\').value = \'\';
    document.getElementById(\'rmNameSelect\').value = \'\';
    loadRmLevelData();
});

// =============================================
// LOAD RM LEVEL DATA
// =============================================';

    $replaced2 = str_replace($old2, $new2, $f2);
    if ($replaced2 === $f2) {
        echo "WARNING index: tidak ditemukan, tambah manual!\n";
    } else {
        file_put_contents('resources/views/daily/index.blade.php', $replaced2);
        echo "OK: event listener ditambah ke index\n";
    }
}

<?php
$f = file_get_contents('resources/views/daily/index.blade.php');

$old = "// =============================================
// LOAD RM LEVEL DATA
// =============================================";

$new = "// =============================================
// RM FILTER EVENTS
// =============================================
document.addEventListener('DOMContentLoaded', function() {
    // Pasang setelah DOM ready karena elemen ada di charts partial
    setTimeout(function() {
        document.getElementById('rmTypeSelect')?.addEventListener('change', loadRmLevelData);
        document.getElementById('rmNameSelect')?.addEventListener('change', loadRmLevelData);
        document.getElementById('resetRmFilters')?.addEventListener('click', function() {
            document.getElementById('rmTypeSelect').value = '';
            document.getElementById('rmNameSelect').value = '';
            loadRmLevelData();
        });
    }, 200);
});

// =============================================
// LOAD RM LEVEL DATA
// =============================================";

$replaced = str_replace($old, $new, $f);
if ($replaced === $f) {
    echo "WARNING: tidak ditemukan!\n";
} else {
    file_put_contents('resources/views/daily/index.blade.php', $replaced);
    echo "OK: event listener added\n";
}

<?php
$f = file_get_contents('resources/views/daily/partials/charts.blade.php');

// Tambah Select2 CDN setelah chart.js
$old = '<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.js"></script>';
$new = '<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.js"></script>';

$replaced = str_replace($old, $new, $f);
file_put_contents('resources/views/daily/partials/charts.blade.php', $replaced);
echo "OK: Select2 CSS added\n";

// Tambah Select2 JS setelah annotation plugin
$f2 = file_get_contents('resources/views/daily/partials/charts.blade.php');
$old2 = '<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-annotation@3.0.1/dist/chartjs-plugin-annotation.min.js"></script>';
$new2 = '<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-annotation@3.0.1/dist/chartjs-plugin-annotation.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>';

$replaced2 = str_replace($old2, $new2, $f2);
file_put_contents('resources/views/daily/partials/charts.blade.php', $replaced2);
echo "OK: Select2 JS added\n";

// Init Select2 setelah loadRmFilters
$f3 = file_get_contents('resources/views/daily/partials/charts.blade.php');
$old3 = '    // Load filter options
    loadRmFilters();

    // Event listener filter RM
    document.getElementById(\'rmTypeSelect\').addEventListener(\'change\', function() {
        loadRmNameOptions(this.value);
        loadRmLevelData();
    });
    document.getElementById(\'rmNameSelect\').addEventListener(\'change\', function() {
        loadRmLevelData();
    });
    document.getElementById(\'resetRmFilters\').addEventListener(\'click\', function() {
        document.getElementById(\'rmTypeSelect\').value = \'\';
        loadRmNameOptions(\'\');
        document.getElementById(\'rmNameSelect\').value = \'\';
        loadRmLevelData();
    });';

$new3 = '    // Load filter options
    loadRmFilters();

    // Init Select2 untuk Material Name
    $(\'#rmNameSelect\').select2({
        placeholder: \'Search material...\',
        allowClear: true,
        width: \'250px\'
    });

    // Event listener filter RM
    document.getElementById(\'rmTypeSelect\').addEventListener(\'change\', function() {
        loadRmNameOptions(this.value);
        // Re-init select2 setelah options berubah
        $(\'#rmNameSelect\').val(\'\').trigger(\'change.select2\');
        loadRmLevelData();
    });

    // Select2 change event
    $(\'#rmNameSelect\').on(\'change\', function() {
        loadRmLevelData();
    });

    document.getElementById(\'resetRmFilters\').addEventListener(\'click\', function() {
        document.getElementById(\'rmTypeSelect\').value = \'\';
        loadRmNameOptions(\'\');
        $(\'#rmNameSelect\').val(\'\').trigger(\'change\');
        loadRmLevelData();
    });';

$replaced3 = str_replace($old3, $new3, $f3);
if ($replaced3 === $f3) {
    echo "WARNING: event listener tidak ditemukan!\n";
} else {
    file_put_contents('resources/views/daily/partials/charts.blade.php', $replaced3);
    echo "OK: Select2 init added\n";
}

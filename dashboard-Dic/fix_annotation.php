<?php
$f = file_get_contents('resources/views/daily/partials/charts.blade.php');

// Ganti script CDN chart.js + tambah annotation plugin
$old = '<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.js"></script>';
$new = '<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-annotation@3.0.1/dist/chartjs-plugin-annotation.min.js"></script>';

$replaced = str_replace($old, $new, $f);
file_put_contents('resources/views/daily/partials/charts.blade.php', $replaced);
echo "OK: annotation plugin added\n";

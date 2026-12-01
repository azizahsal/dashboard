<?php
$f = file_get_contents('resources/views/daily/partials/charts.blade.php');

// Ubah container utama dari flex kolom fixed jadi scrollable
$old = '<div class="h-full flex flex-col gap-4">';
$new = '<div class="flex flex-col gap-4 pb-4">';

$replaced = str_replace($old, $new, $f);

// Ubah flex-1 chart pertama jadi fixed height
$old2 = '    <div class="flex-1 bg-gradient-to-br from-indigo-50 to-indigo-100 dark:from-slate-800 dark:to-slate-700 rounded-xl shadow-xl p-5 flex flex-col border border-indigo-200 dark:border-slate-600">';
$new2 = '    <div class="bg-gradient-to-br from-indigo-50 to-indigo-100 dark:from-slate-800 dark:to-slate-700 rounded-xl shadow-xl p-5 flex flex-col border border-indigo-200 dark:border-slate-600" style="height:420px">';

$replaced = str_replace($old2, $new2, $replaced);

// Ubah flex-1 chart kedua jadi fixed height
$old3 = '    <div class="flex-1 bg-gradient-to-br from-emerald-50 to-emerald-100 dark:from-slate-800 dark:to-slate-700 rounded-xl shadow-xl p-5 flex flex-col border border-emerald-200 dark:border-slate-600">';
$new3 = '    <div class="bg-gradient-to-br from-emerald-50 to-emerald-100 dark:from-slate-800 dark:to-slate-700 rounded-xl shadow-xl p-5 flex flex-col border border-emerald-200 dark:border-slate-600" style="height:420px">';

$replaced = str_replace($old3, $new3, $replaced);

file_put_contents('resources/views/daily/partials/charts.blade.php', $replaced);
echo "OK: layout fixed\n";

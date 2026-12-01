<?php
$f = file_get_contents('resources/views/daily/partials/charts.blade.php');

$old = '                // LINE 1: MaxUse
                {
                    label: \'Max Use\',
                    data: [],
                    borderColor: \'rgba(239, 68, 68, 1)\',
                    backgroundColor: \'transparent\',
                    borderWidth: 2,
                    borderDash: [6, 3],
                    pointRadius: 0,
                    pointHoverRadius: 4,
                    type: \'line\',
                    order: 1,
                    tension: 0,
                },
                // LINE 2: AvgUse
                {
                    label: \'Avg Use\',
                    data: [],
                    borderColor: \'rgba(234, 179, 8, 1)\',
                    backgroundColor: \'transparent\',
                    borderWidth: 2,
                    borderDash: [6, 3],
                    pointRadius: 0,
                    pointHoverRadius: 4,
                    type: \'line\',
                    order: 1,
                    tension: 0,
                },
                // LINE 3: MinUse
                {
                    label: \'Min Use\',
                    data: [],
                    borderColor: \'rgba(34, 197, 94, 1)\',
                    backgroundColor: \'transparent\',
                    borderWidth: 2,
                    borderDash: [6, 3],
                    pointRadius: 0,
                    pointHoverRadius: 4,
                    type: \'line\',
                    order: 1,
                    tension: 0,
                },';

$new = '                // Min/Avg/Max ditampilkan sebagai annotation per bar';

$replaced = str_replace($old, $new, $f);
if ($replaced === $f) {
    echo "WARNING: tidak ditemukan!\n";
} else {
    file_put_contents("resources/views/daily/partials/charts.blade.php", $replaced);
    echo "OK: line datasets removed\n";
}

// Tambah annotation plugin ke options rmLevelChart
$f2 = file_get_contents("resources/views/daily/partials/charts.blade.php");
$old2 = "            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: { font: { size: 11, weight: '600' }, padding: 12, usePointStyle: true }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    titleFont: { size: 13, weight: 'bold' },
                    bodyFont: { size: 12 },
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': ' + formatCurrency(context.parsed.y);
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    position: 'left',";

$new2 = "            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: { font: { size: 11, weight: '600' }, padding: 12, usePointStyle: true }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    titleFont: { size: 13, weight: 'bold' },
                    bodyFont: { size: 12 },
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': ' + formatCurrency(context.parsed.y);
                        }
                    }
                },
                annotation: { annotations: {} }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    position: 'left',";

$replaced2 = str_replace($old2, $new2, $f2);
if ($replaced2 === $f2) {
    echo "WARNING: options tidak ditemukan!\n";
} else {
    file_put_contents("resources/views/daily/partials/charts.blade.php", $replaced2);
    echo "OK: annotation options added\n";
}

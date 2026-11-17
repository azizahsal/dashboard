<?php
$f = file_get_contents('resources/views/daily/partials/charts.blade.php');

$old = '    // Sembunyikan title hint
    window.rmLevelChart.options.plugins.title = { display: false };

    window.rmLevelChart.data.labels           = labels;
    window.rmLevelChart.data.datasets[0].data = stock;
    window.rmLevelChart.data.datasets[1].data = os;
    window.rmLevelChart.data.datasets[2].data = reserved;

    // Build annotation per bar - 3 garis horizontal Min/Avg/Max
    const annotations = {};
    labels.forEach(function(label, i) {
        annotations[\'max_\' + i] = {
            type: \'line\',
            xMin: i - 0.4,
            xMax: i + 0.4,
            yMin: maxUse[i],
            yMax: maxUse[i],
            borderColor: \'rgba(239, 68, 68, 1)\',
            borderWidth: 3,
        };
        annotations[\'avg_\' + i] = {
            type: \'line\',
            xMin: i - 0.4,
            xMax: i + 0.4,
            yMin: avgUse[i],
            yMax: avgUse[i],
            borderColor: \'rgba(234, 179, 8, 1)\',
            borderWidth: 3,
        };
        annotations[\'min_\' + i] = {
            type: \'line\',
            xMin: i - 0.4,
            xMax: i + 0.4,
            yMin: minUse[i],
            yMax: minUse[i],
            borderColor: \'rgba(34, 197, 94, 1)\',
            borderWidth: 3,
        };
    });

    window.rmLevelChart.options.plugins.annotation = { annotations };
    window.rmLevelChart.update();

    console.log(\'✅ RM Level chart updated:\', labels.length, \'items\');
}';

$new = '    // Sembunyikan title hint
    window.rmLevelChart.options.plugins.title = { display: false };

    // SUM semua nilai (kalau filter material = 1 material, sum = nilai itu sendiri)
    const totalStock    = stock.reduce((a, b)    => a + (parseFloat(b) || 0), 0);
    const totalOs       = os.reduce((a, b)       => a + (parseFloat(b) || 0), 0);
    const totalReserved = reserved.reduce((a, b) => a + (parseFloat(b) || 0), 0);

    // Rata-rata Min/Avg/Max (kalau 1 material = nilai itu sendiri)
    const avgMin = minUse.length ? minUse.reduce((a, b) => a + (parseFloat(b) || 0), 0) / minUse.length : 0;
    const avgAvg = avgUse.length ? avgUse.reduce((a, b) => a + (parseFloat(b) || 0), 0) / avgUse.length : 0;
    const avgMax = maxUse.length ? maxUse.reduce((a, b) => a + (parseFloat(b) || 0), 0) / maxUse.length : 0;

    // X axis hanya 3: Stock, OS, Reserved
    window.rmLevelChart.data.labels           = [\'Stock\', \'OS\', \'Reserved\'];
    window.rmLevelChart.data.datasets[0].data = [totalStock, null, null];
    window.rmLevelChart.data.datasets[1].data = [null, totalOs, null];
    window.rmLevelChart.data.datasets[2].data = [null, null, totalReserved];

    // 3 garis horizontal flat: Min, Avg, Max
    const annotations = {
        maxLine: {
            type: \'line\',
            yMin: avgMax,
            yMax: avgMax,
            borderColor: \'rgba(239, 68, 68, 1)\',
            borderWidth: 2,
            borderDash: [6, 3],
            label: {
                display: true,
                content: \'Max: \' + Math.round(avgMax).toLocaleString(),
                position: \'end\',
                backgroundColor: \'rgba(239, 68, 68, 0.8)\',
                color: \'white\',
                font: { size: 11, weight: \'bold\' },
                padding: 4,
            }
        },
        avgLine: {
            type: \'line\',
            yMin: avgAvg,
            yMax: avgAvg,
            borderColor: \'rgba(234, 179, 8, 1)\',
            borderWidth: 2,
            borderDash: [6, 3],
            label: {
                display: true,
                content: \'Avg: \' + Math.round(avgAvg).toLocaleString(),
                position: \'end\',
                backgroundColor: \'rgba(234, 179, 8, 0.8)\',
                color: \'white\',
                font: { size: 11, weight: \'bold\' },
                padding: 4,
            }
        },
        minLine: {
            type: \'line\',
            yMin: avgMin,
            yMax: avgMin,
            borderColor: \'rgba(34, 197, 94, 1)\',
            borderWidth: 2,
            borderDash: [6, 3],
            label: {
                display: true,
                content: \'Min: \' + Math.round(avgMin).toLocaleString(),
                position: \'end\',
                backgroundColor: \'rgba(34, 197, 94, 0.8)\',
                color: \'white\',
                font: { size: 11, weight: \'bold\' },
                padding: 4,
            }
        },
    };

    window.rmLevelChart.options.plugins.annotation = { annotations };
    window.rmLevelChart.update();

    console.log(\'✅ RM Level chart updated - Stock:\', totalStock, \'OS:\', totalOs, \'Reserved:\', totalReserved);
}';

$replaced = str_replace($old, $new, $f);
if ($replaced === $f) {
    echo "WARNING: tidak ditemukan!\n";
} else {
    file_put_contents("resources/views/daily/partials/charts.blade.php", $replaced);
    echo "OK: fix done\n";
}

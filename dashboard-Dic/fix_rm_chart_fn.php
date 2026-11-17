<?php
$f = file_get_contents('resources/views/daily/partials/charts.blade.php');

$old = 'function updateRmLevelChart(data) {
    if (!window.rmLevelChart) return;

    window.rmLevelChart.data.labels               = data.labels      || [];
    window.rmLevelChart.data.datasets[0].data     = data.stock       || [];
    window.rmLevelChart.data.datasets[1].data     = data.os          || [];
    window.rmLevelChart.data.datasets[2].data     = data.reserved    || [];
    window.rmLevelChart.data.datasets[3].data     = data.max_use     || [];
    window.rmLevelChart.data.datasets[4].data     = data.avg_use     || [];
    window.rmLevelChart.data.datasets[5].data     = data.min_use     || [];
    window.rmLevelChart.update();

    console.log(\'✅ RM Level chart updated:\', (data.labels || []).length, \'items\');
}';

$new = 'function updateRmLevelChart(data) {
    if (!window.rmLevelChart) return;

    const labels   = data.labels   || [];
    const stock    = data.stock    || [];
    const os       = data.os       || [];
    const reserved = data.reserved || [];
    const maxUse   = data.max_use  || [];
    const avgUse   = data.avg_use  || [];
    const minUse   = data.min_use  || [];

    // Update bar datasets
    window.rmLevelChart.data.labels           = labels;
    window.rmLevelChart.data.datasets[0].data = stock;
    window.rmLevelChart.data.datasets[1].data = os;
    window.rmLevelChart.data.datasets[2].data = reserved;

    // Hapus line datasets lama (index 3,4,5)
    window.rmLevelChart.data.datasets = window.rmLevelChart.data.datasets.slice(0, 3);

    // Build annotation per material - 3 garis horizontal pendek per bar
    const annotations = {};
    labels.forEach(function(label, i) {
        const xPos = i; // posisi bar

        // Garis MAX - merah
        annotations["max_" + i] = {
            type: "line",
            scaleID: "x",
            value: xPos,
            borderColor: "rgba(239, 68, 68, 0.9)",
            borderWidth: 3,
            label: {
                display: false
            },
            xMin: xPos - 0.4,
            xMax: xPos + 0.4,
            yMin: maxUse[i],
            yMax: maxUse[i],
            // override ke box annotation
        };

        // Garis AVG - kuning
        annotations["avg_" + i] = {
            type: "line",
            xMin: xPos - 0.4,
            xMax: xPos + 0.4,
            yMin: avgUse[i],
            yMax: avgUse[i],
            borderColor: "rgba(234, 179, 8, 0.9)",
            borderWidth: 3,
        };

        // Garis MIN - hijau
        annotations["min_" + i] = {
            type: "line",
            xMin: xPos - 0.4,
            xMax: xPos + 0.4,
            yMin: minUse[i],
            yMax: minUse[i],
            borderColor: "rgba(34, 197, 94, 0.9)",
            borderWidth: 3,
        };
    });

    // Apply annotations
    window.rmLevelChart.options.plugins.annotation = { annotations };
    window.rmLevelChart.update();

    console.log("✅ RM Level chart updated:", labels.length, "items");
}';

$replaced = str_replace($old, $new, $f);
if ($replaced === $f) {
    echo "WARNING: tidak ditemukan!\n";
} else {
    file_put_contents("resources/views/daily/partials/charts.blade.php", $replaced);
    echo "OK: updateRmLevelChart updated\n";
}

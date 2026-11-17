<?php
$f = file_get_contents('resources/views/daily/partials/charts.blade.php');

$old = "            maxLine: {
                type: 'line', yMin: valMax, yMax: valMax,
                borderColor: 'rgba(239,68,68,1)', borderWidth: 2, borderDash: [6,3],
                label: { display: true, content: 'Max: ' + Math.round(valMax).toLocaleString(), position: 'end', backgroundColor: 'rgba(239,68,68,0.85)', color: 'white', font: { size: 11, weight: 'bold' }, padding: 4 }
            },
            avgLine: {
                type: 'line', yMin: valAvg, yMax: valAvg,
                borderColor: 'rgba(234,179,8,1)', borderWidth: 2, borderDash: [6,3],
                label: { display: true, content: 'Avg: ' + Math.round(valAvg).toLocaleString(), position: 'end', backgroundColor: 'rgba(234,179,8,0.85)', color: 'white', font: { size: 11, weight: 'bold' }, padding: 4 }
            },
            minLine: {
                type: 'line', yMin: valMin, yMax: valMin,
                borderColor: 'rgba(34,197,94,1)', borderWidth: 2, borderDash: [6,3],
                label: { display: true, content: 'Min: ' + Math.round(valMin).toLocaleString(), position: 'end', backgroundColor: 'rgba(34,197,94,0.85)', color: 'white', font: { size: 11, weight: 'bold' }, padding: 4 }
            }";

$new = "            maxLine: {
                type: 'line', yMin: valMax, yMax: valMax,
                borderColor: 'rgba(239,68,68,1)', borderWidth: 2, borderDash: [6,3],
                label: { display: true, content: 'Max: ' + Math.round(valMax).toLocaleString(), position: 'start', backgroundColor: 'rgba(239,68,68,0.85)', color: 'white', font: { size: 11, weight: 'bold' }, padding: 4, yAdjust: -12 }
            },
            avgLine: {
                type: 'line', yMin: valAvg, yMax: valAvg,
                borderColor: 'rgba(234,179,8,1)', borderWidth: 2, borderDash: [6,3],
                label: { display: true, content: 'Avg: ' + Math.round(valAvg).toLocaleString(), position: 'center', backgroundColor: 'rgba(234,179,8,0.85)', color: 'white', font: { size: 11, weight: 'bold' }, padding: 4, yAdjust: -12 }
            },
            minLine: {
                type: 'line', yMin: valMin, yMax: valMin,
                borderColor: 'rgba(34,197,94,1)', borderWidth: 2, borderDash: [6,3],
                label: { display: true, content: 'Min: ' + Math.round(valMin).toLocaleString(), position: 'end', backgroundColor: 'rgba(34,197,94,0.85)', color: 'white', font: { size: 11, weight: 'bold' }, padding: 4, yAdjust: -12 }
            }";

$replaced = str_replace($old, $new, $f);
if ($replaced === $f) {
    echo "WARNING: tidak ditemukan!\n";
} else {
    file_put_contents('resources/views/daily/partials/charts.blade.php', $replaced);
    echo "OK: label positions updated\n";
}

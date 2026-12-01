<?php
$content = <<<'BLADE'
{{-- resources/views/daily/partials/charts.blade.php --}}

<div class="flex flex-col gap-4 pb-4">

    {{-- CHART 1: DAILY TREND --}}
    <div class="bg-gradient-to-br from-indigo-50 to-indigo-100 dark:from-slate-800 dark:to-slate-700 rounded-xl shadow-xl p-5 flex flex-col border border-indigo-200 dark:border-slate-600" style="height:420px">
        <div class="flex items-center mb-4 flex-shrink-0">
            <div class="bg-indigo-500 p-3 rounded-xl mr-3 shadow-lg">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-bold text-gray-800 dark:text-white">Daily Trend</h3>
                <p class="text-xs text-gray-600 dark:text-gray-300">Daily (bars) vs Cumulative (lines)</p>
            </div>
        </div>
        <div class="flex-1 bg-white dark:bg-slate-800 rounded-lg shadow-inner p-3 min-h-0">
            <canvas id="dailyTrendChart"></canvas>
        </div>
    </div>

    {{-- CHART 2: RM LEVEL --}}
    <div class="bg-gradient-to-br from-emerald-50 to-emerald-100 dark:from-slate-800 dark:to-slate-700 rounded-xl shadow-xl p-5 flex flex-col border border-emerald-200 dark:border-slate-600" style="height:480px">
        <div class="flex items-center justify-between mb-4 flex-shrink-0">
            <div class="flex items-center">
                <div class="bg-emerald-500 p-3 rounded-xl mr-3 shadow-lg">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-800 dark:text-white">RM Level</h3>
                    <p class="text-xs text-gray-600 dark:text-gray-300">Stock, OS, Reserved vs Min/Avg/Max reference lines</p>
                </div>
            </div>
            <div class="flex gap-3 items-end">
                <div>
                    <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Type</label>
                    <select id="rmTypeSelect" class="px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-sm focus:ring-2 focus:ring-emerald-500">
                        <option value="">All Types</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Material Name</label>
                    <select id="rmNameSelect" class="px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-sm focus:ring-2 focus:ring-emerald-500 min-w-[200px]">
                        <option value="">All Materials</option>
                    </select>
                </div>
                <button id="resetRmFilters" class="px-3 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg text-sm font-medium transition-colors flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    Reset
                </button>
            </div>
        </div>
        <div class="flex-1 bg-white dark:bg-slate-800 rounded-lg shadow-inner p-3 min-h-0">
            <canvas id="rmLevelChart"></canvas>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-annotation@3.0.1/dist/chartjs-plugin-annotation.min.js"></script>

<script>

if (typeof formatCurrency === 'undefined') {
    window.formatCurrency = function(num) {
        if (!num || num === 0) return '0';
        return Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    };
}

// =============================================
// CHART 1: DAILY TREND
// =============================================
let dailyTrendChart;

document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('dailyTrendChart');
    dailyTrendChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: [],
            datasets: [
                { label: 'Production (Daily)', data: [], backgroundColor: 'rgba(59,130,246,0.6)', borderColor: 'rgba(59,130,246,1)', borderWidth: 1, type: 'bar', order: 2, yAxisID: 'y1' },
                { label: 'Sales (Daily)', data: [], backgroundColor: 'rgba(34,197,94,0.6)', borderColor: 'rgba(34,197,94,1)', borderWidth: 1, type: 'bar', order: 2, yAxisID: 'y1' },
                { label: 'Production (Cumulative)', data: [], borderColor: 'rgba(99,102,241,1)', backgroundColor: 'rgba(99,102,241,0.1)', fill: false, tension: 0.4, borderWidth: 2, pointRadius: 2, pointHoverRadius: 4, type: 'line', order: 1, yAxisID: 'y1' },
                { label: 'Sales (Cumulative)', data: [], borderColor: 'rgba(16,185,129,1)', backgroundColor: 'rgba(16,185,129,0.1)', fill: false, tension: 0.4, borderWidth: 2, pointRadius: 2, pointHoverRadius: 4, type: 'line', order: 1, yAxisID: 'y1' }
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { display: true, position: 'top', labels: { font: { size: 11, weight: '600' }, padding: 12, usePointStyle: true } },
                tooltip: { backgroundColor: 'rgba(0,0,0,0.8)', padding: 12, callbacks: { label: ctx => ctx.dataset.label + ': ' + formatCurrency(ctx.parsed.y) } }
            },
            scales: {
                y1: { type: 'linear', display: true, position: 'right', beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' }, ticks: { callback: v => formatCurrency(v) }, title: { display: true, text: 'Quantity' } },
                x:  { grid: { display: false }, ticks: { maxRotation: 45, minRotation: 0 } }
            }
        }
    });

    // =============================================
    // CHART 2: RM LEVEL
    // =============================================
    const ctx2 = document.getElementById('rmLevelChart');
    window.rmLevelChart = new Chart(ctx2, {
        type: 'bar',
        data: {
            labels: ['Stock', 'OS', 'Reserved'],
            datasets: [
                { label: 'Stock',    data: [null, null, null], backgroundColor: 'rgba(59,130,246,0.7)',  borderColor: 'rgba(59,130,246,1)',  borderWidth: 1 },
                { label: 'OS',       data: [null, null, null], backgroundColor: 'rgba(249,115,22,0.7)', borderColor: 'rgba(249,115,22,1)', borderWidth: 1 },
                { label: 'Reserved', data: [null, null, null], backgroundColor: 'rgba(168,85,247,0.7)', borderColor: 'rgba(168,85,247,1)', borderWidth: 1 },
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { display: true, position: 'top', labels: { font: { size: 11, weight: '600' }, padding: 12, usePointStyle: true } },
                tooltip: { backgroundColor: 'rgba(0,0,0,0.8)', padding: 12, callbacks: { label: ctx => ctx.dataset.label + ': ' + formatCurrency(ctx.parsed.y) } },
                annotation: { annotations: {} },
                title: {
                    display: true,
                    text: 'Pilih Material Name untuk melihat chart',
                    font: { size: 14 }, color: '#6b7280', padding: { top: 80 }
                }
            },
            scales: {
                y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' }, ticks: { callback: v => formatCurrency(v) }, title: { display: true, text: 'Quantity' } },
                x: { grid: { display: false } }
            }
        }
    });

    loadRmFilters();
});

// =============================================
// DAILY CHART UPDATE
// =============================================
function updateDailyCharts(data) {
    if (!data || !data.charts || !dailyTrendChart) return;
    dailyTrendChart.data.labels           = Object.keys(data.charts.production_daily || {});
    dailyTrendChart.data.datasets[0].data = Object.values(data.charts.production_daily || {});
    dailyTrendChart.data.datasets[1].data = Object.values(data.charts.sales_daily || {});
    dailyTrendChart.data.datasets[2].data = Object.values(data.charts.production_kumulatif || {});
    dailyTrendChart.data.datasets[3].data = Object.values(data.charts.sales_kumulatif || {});
    dailyTrendChart.update();
}

// =============================================
// RM LEVEL CHART UPDATE
// =============================================
function updateRmLevelChart(data) {
    if (!window.rmLevelChart) return;

    const stock    = data.stock    || [];
    const os       = data.os       || [];
    const reserved = data.reserved || [];
    const maxUse   = data.max_use  || [];
    const avgUse   = data.avg_use  || [];
    const minUse   = data.min_use  || [];

    const selectedName = document.getElementById('rmNameSelect')?.value || '';

    // Kalau belum pilih material, tampilkan hint
    if (!selectedName) {
        window.rmLevelChart.data.datasets[0].data = [null, null, null];
        window.rmLevelChart.data.datasets[1].data = [null, null, null];
        window.rmLevelChart.data.datasets[2].data = [null, null, null];
        window.rmLevelChart.options.plugins.annotation = { annotations: {} };
        window.rmLevelChart.options.plugins.title = { display: true, text: 'Pilih Material Name untuk melihat chart', font: { size: 14 }, color: '#6b7280', padding: { top: 80 } };
        window.rmLevelChart.update();
        return;
    }

    // Sembunyikan hint
    window.rmLevelChart.options.plugins.title = { display: false };

    // SUM nilai
    const totalStock    = stock.reduce((a, b)    => a + (parseFloat(b) || 0), 0);
    const totalOs       = os.reduce((a, b)       => a + (parseFloat(b) || 0), 0);
    const totalReserved = reserved.reduce((a, b) => a + (parseFloat(b) || 0), 0);

    // Rata-rata Min/Avg/Max
    const sumMin = minUse.reduce((a, b) => a + (parseFloat(b) || 0), 0);
    const sumAvg = avgUse.reduce((a, b) => a + (parseFloat(b) || 0), 0);
    const sumMax = maxUse.reduce((a, b) => a + (parseFloat(b) || 0), 0);
    const n      = minUse.length || 1;
    const valMin = sumMin / n;
    const valAvg = sumAvg / n;
    const valMax = sumMax / n;

    // Set data bar - tiap dataset hanya isi 1 posisi
    window.rmLevelChart.data.datasets[0].data = [totalStock,    null,    null];
    window.rmLevelChart.data.datasets[1].data = [null,    totalOs,       null];
    window.rmLevelChart.data.datasets[2].data = [null,    null,    totalReserved];

    // 3 garis horizontal flat
    window.rmLevelChart.options.plugins.annotation = {
        annotations: {
            maxLine: {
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
            }
        }
    };

    window.rmLevelChart.update();
    console.log('✅ RM Level - Stock:', totalStock, 'OS:', totalOs, 'Reserved:', totalReserved, 'Min:', valMin, 'Avg:', valAvg, 'Max:', valMax);
}

// =============================================
// RM LEVEL: LOAD FILTERS
// =============================================
function loadRmFilters() {
    fetch('/rmlevel/filters')
        .then(res => res.json())
        .then(data => {
            const typeSelect = document.getElementById('rmTypeSelect');
            const nameSelect = document.getElementById('rmNameSelect');
            (data.types || []).forEach(t => { typeSelect.innerHTML += `<option value="${t}">${t}</option>`; });
            (data.names || []).forEach(n => { nameSelect.innerHTML += `<option value="${n}">${n}</option>`; });
        })
        .catch(err => console.error('Error loading RM filters:', err));
}

// =============================================
// RM FILTER EVENTS
// =============================================
document.getElementById('rmTypeSelect')?.addEventListener('change', loadRmLevelData);
document.getElementById('rmNameSelect')?.addEventListener('change', loadRmLevelData);
document.getElementById('resetRmFilters')?.addEventListener('click', function() {
    document.getElementById('rmTypeSelect').value = '';
    document.getElementById('rmNameSelect').value = '';
    loadRmLevelData();
});

</script>
BLADE;

file_put_contents('resources/views/daily/partials/charts.blade.php', $content);
echo "OK: charts.blade.php rewritten\n";

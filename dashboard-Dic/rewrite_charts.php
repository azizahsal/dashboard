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
                    <select id="rmNameSelect" class="px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-sm focus:ring-2 focus:ring-emerald-500 min-w-[180px]">
                        <option value="">All Materials</option>
                    </select>
                </div>
                <button id="resetRmFilters" class="px-3 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg text-sm font-medium transition-colors duration-200 flex items-center gap-1">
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
                {
                    label: 'Production (Daily)',
                    data: [],
                    backgroundColor: 'rgba(59, 130, 246, 0.6)',
                    borderColor: 'rgba(59, 130, 246, 1)',
                    borderWidth: 1,
                    type: 'bar',
                    order: 2,
                    yAxisID: 'y1'
                },
                {
                    label: 'Sales (Daily)',
                    data: [],
                    backgroundColor: 'rgba(34, 197, 94, 0.6)',
                    borderColor: 'rgba(34, 197, 94, 1)',
                    borderWidth: 1,
                    type: 'bar',
                    order: 2,
                    yAxisID: 'y1'
                },
                {
                    label: 'Production (Cumulative)',
                    data: [],
                    borderColor: 'rgba(99, 102, 241, 1)',
                    backgroundColor: 'rgba(99, 102, 241, 0.1)',
                    fill: false,
                    tension: 0.4,
                    borderWidth: 2,
                    pointRadius: 2,
                    pointHoverRadius: 4,
                    type: 'line',
                    order: 1,
                    yAxisID: 'y1'
                },
                {
                    label: 'Sales (Cumulative)',
                    data: [],
                    borderColor: 'rgba(16, 185, 129, 1)',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    fill: false,
                    tension: 0.4,
                    borderWidth: 2,
                    pointRadius: 2,
                    pointHoverRadius: 4,
                    type: 'line',
                    order: 1,
                    yAxisID: 'y1'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: { font: { size: 11, weight: '600' }, padding: 12, usePointStyle: true }
                },
                tooltip: {
                    backgroundColor: 'rgba(0,0,0,0.8)',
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
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    beginAtZero: true,
                    grid: { color: 'rgba(0,0,0,0.05)', drawBorder: false },
                    ticks: { font: { size: 11 }, callback: v => formatCurrency(v) },
                    title: { display: true, text: 'Quantity', font: { size: 11, weight: 'bold' } }
                },
                x: {
                    grid: { display: false },
                    ticks: { font: { size: 11 }, maxRotation: 45, minRotation: 0 }
                }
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
            labels: [],
            datasets: [
                {
                    label: 'Stock',
                    data: [],
                    backgroundColor: 'rgba(59, 130, 246, 0.65)',
                    borderColor: 'rgba(59, 130, 246, 1)',
                    borderWidth: 1,
                    order: 2,
                },
                {
                    label: 'OS',
                    data: [],
                    backgroundColor: 'rgba(249, 115, 22, 0.65)',
                    borderColor: 'rgba(249, 115, 22, 1)',
                    borderWidth: 1,
                    order: 2,
                },
                {
                    label: 'Reserved',
                    data: [],
                    backgroundColor: 'rgba(168, 85, 247, 0.65)',
                    borderColor: 'rgba(168, 85, 247, 1)',
                    borderWidth: 1,
                    order: 2,
                },
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: { font: { size: 11, weight: '600' }, padding: 12, usePointStyle: true }
                },
                tooltip: {
                    backgroundColor: 'rgba(0,0,0,0.8)',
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
                    position: 'left',
                    grid: { color: 'rgba(0,0,0,0.05)' },
                    ticks: { font: { size: 11 }, callback: v => formatCurrency(v) },
                    title: { display: true, text: 'Quantity', font: { size: 11, weight: 'bold' } }
                },
                x: {
                    grid: { display: false },
                    ticks: { font: { size: 10 }, maxRotation: 45, minRotation: 0 }
                }
            }
        }
    });

    loadRmFilters();
});

// =============================================
// DAILY CHART UPDATE
// =============================================
function updateDailyCharts(data) {
    if (!data || !data.charts) return;
    if (dailyTrendChart) {
        const days           = Object.keys(data.charts.production_daily || {});
        const prodDaily      = Object.values(data.charts.production_daily || {});
        const salesDaily     = Object.values(data.charts.sales_daily || {});
        const prodCumulative = Object.values(data.charts.production_kumulatif || {});
        const salesCumulative= Object.values(data.charts.sales_kumulatif || {});
        dailyTrendChart.data.labels           = days;
        dailyTrendChart.data.datasets[0].data = prodDaily;
        dailyTrendChart.data.datasets[1].data = salesDaily;
        dailyTrendChart.data.datasets[2].data = prodCumulative;
        dailyTrendChart.data.datasets[3].data = salesCumulative;
        dailyTrendChart.update();
    }
}

// =============================================
// RM LEVEL: UPDATE CHART + ANNOTATIONS
// =============================================
function updateRmLevelChart(data) {
    if (!window.rmLevelChart) return;

    const labels   = data.labels   || [];
    const stock    = data.stock    || [];
    const os       = data.os       || [];
    const reserved = data.reserved || [];
    const maxUse   = data.max_use  || [];
    const avgUse   = data.avg_use  || [];
    const minUse   = data.min_use  || [];

    window.rmLevelChart.data.labels           = labels;
    window.rmLevelChart.data.datasets[0].data = stock;
    window.rmLevelChart.data.datasets[1].data = os;
    window.rmLevelChart.data.datasets[2].data = reserved;

    // Build annotation per material - 3 garis horizontal pendek per bar
    const annotations = {};
    labels.forEach(function(label, i) {
        annotations['max_' + i] = {
            type: 'line',
            xMin: i - 0.4,
            xMax: i + 0.4,
            yMin: maxUse[i],
            yMax: maxUse[i],
            borderColor: 'rgba(239, 68, 68, 1)',
            borderWidth: 3,
        };
        annotations['avg_' + i] = {
            type: 'line',
            xMin: i - 0.4,
            xMax: i + 0.4,
            yMin: avgUse[i],
            yMax: avgUse[i],
            borderColor: 'rgba(234, 179, 8, 1)',
            borderWidth: 3,
        };
        annotations['min_' + i] = {
            type: 'line',
            xMin: i - 0.4,
            xMax: i + 0.4,
            yMin: minUse[i],
            yMax: minUse[i],
            borderColor: 'rgba(34, 197, 94, 1)',
            borderWidth: 3,
        };
    });

    window.rmLevelChart.options.plugins.annotation = { annotations };
    window.rmLevelChart.update();

    console.log('✅ RM Level chart updated:', labels.length, 'items');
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
            (data.types || []).forEach(t => {
                typeSelect.innerHTML += `<option value="${t}">${t}</option>`;
            });
            (data.names || []).forEach(n => {
                nameSelect.innerHTML += `<option value="${n}">${n}</option>`;
            });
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

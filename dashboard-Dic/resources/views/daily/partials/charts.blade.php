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

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    /* ✅ Samakan ukuran Select2 (Material Name) dengan native select (Type) */
    .select2-container {
        font-family: inherit;
    }
    .select2-container--default .select2-selection--single {
        height: 42px;
        display: flex;
        align-items: center;
        padding: 0 0.75rem;
        border: 1px solid #d1d5db;
        border-radius: 0.5rem;
        background-color: #fff;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: normal;
        padding: 0;
        color: #374151;
        font-size: 0.875rem;
    }
    .select2-container--default .select2-selection--single .select2-selection__placeholder {
        color: #9ca3af;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 42px;
        top: 0;
        right: 8px;
    }
    .select2-container--default.select2-container--open .select2-selection--single,
    .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: #10b981;
        box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.35);
    }
    .select2-dropdown {
        border-color: #d1d5db;
        border-radius: 0.5rem;
        font-size: 0.875rem;
    }

    /* Dark mode */
    .dark .select2-container--default .select2-selection--single {
        background-color: #374151;
        border-color: #4b5563;
    }
    .dark .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #d1d5db;
    }
    .dark .select2-dropdown {
        background-color: #374151;
        border-color: #4b5563;
        color: #d1d5db;
    }
    .dark .select2-results__option {
        color: #d1d5db;
    }
    .dark .select2-search__field {
        background-color: #4b5563;
        color: #d1d5db;
    }
</style>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-annotation@3.0.1/dist/chartjs-plugin-annotation.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>

if (typeof formatCurrency === 'undefined') {
    window.formatCurrency = function(num) {
    if (num === null || num === undefined || num === '') return '0';

    num = parseFloat(num);

    if (Math.abs(num) < 1) {
        return num.toLocaleString(undefined, {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    return Math.round(num).toLocaleString();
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
                { label: 'Production (Daily)',      data: [], backgroundColor: 'rgba(59,130,246,0.6)',  borderColor: 'rgba(59,130,246,1)',  borderWidth: 1, type: 'bar',  order: 2, yAxisID: 'y1' },
                { label: 'Sales (Daily)',            data: [], backgroundColor: 'rgba(34,197,94,0.6)',   borderColor: 'rgba(34,197,94,1)',   borderWidth: 1, type: 'bar',  order: 2, yAxisID: 'y1' },
                { label: 'Production (Cumulative)', data: [], borderColor: 'rgba(99,102,241,1)',  backgroundColor: 'rgba(99,102,241,0.1)',  fill: false, tension: 0.4, borderWidth: 2, pointRadius: 2, pointHoverRadius: 4, type: 'line', order: 1, yAxisID: 'y1' },
                { label: 'Sales (Cumulative)',       data: [], borderColor: 'rgba(16,185,129,1)',  backgroundColor: 'rgba(16,185,129,0.1)',  fill: false, tension: 0.4, borderWidth: 2, pointRadius: 2, pointHoverRadius: 4, type: 'line', order: 1, yAxisID: 'y1' },
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { display: true, position: 'top', labels: { font: { size: 11, weight: '600' }, padding: 12, usePointStyle: true } },
                tooltip: { backgroundColor: 'rgba(0,0,0,0.8)', padding: 12, callbacks: { label: function(c) { return c.dataset.label + ': ' + formatCurrency(c.parsed.y); } } }
            },
            scales: {
                y1: { type: 'linear', display: true, position: 'right', beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' }, ticks: { callback: function(v) { return formatCurrency(v); } }, title: { display: true, text: 'Quantity' } },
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
            labels: ['Stock', 'Reserved', 'OS'],
            datasets: [
                {
                    label: 'RM Level',
                    data: [null, null, null],
                    backgroundColor: [
                        'rgba(59,130,246,0.7)',
                        'rgba(168,85,247,0.7)',
                        'rgba(249,115,22,0.7)',
                    ],
                    borderColor: [
                        'rgba(59,130,246,1)',
                        'rgba(168,85,247,1)',
                        'rgba(249,115,22,1)',
                    ],
                    borderWidth: 1
                }
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { display: true, position: 'top', labels: { font: { size: 11, weight: '600' }, padding: 12, usePointStyle: true } },
                tooltip: { backgroundColor: 'rgba(0,0,0,0.8)', padding: 12, callbacks: { label: function(c) { return c.dataset.label + ': ' + formatCurrency(c.parsed.y); } } },
                annotation: { annotations: {} }
            },
            scales: {
                y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' }, ticks: { callback: function(v) { return formatCurrency(v); } }, title: { display: true, text: 'Quantity' } },
                x: { grid: { display: false } }
            }
        }
    });

    // Load filter options
    loadRmFilters();

    // Init Select2 untuk Material Name
    $('#rmNameSelect').select2({
        placeholder: 'Search material...',
        allowClear: true,
        width: '250px'
    });

    // Event listener filter RM
    document.getElementById('rmTypeSelect').addEventListener('change', function() {
        loadRmNameOptions(this.value);
        // Re-init select2 setelah options berubah
        $('#rmNameSelect').val('').trigger('change.select2');
        loadRmLevelData();
    });

    // Select2 change event
    $('#rmNameSelect').on('change', function() {
        loadRmLevelData();
    });

    document.getElementById('resetRmFilters').addEventListener('click', function() {
        document.getElementById('rmTypeSelect').value = '';
        loadRmNameOptions('');
        $('#rmNameSelect').val('').trigger('change');
        loadRmLevelData();
    });
});

// =============================================
// LOAD RM FILTER OPTIONS
// =============================================
function loadRmFilters() {
    fetch('/rmlevel/filters')
        .then(function(res) { return res.json(); })
        .then(function(data) {
            window._rmTypeNames = data.type_names || {};
            window._rmAllNames  = data.names || [];
            var typeSelect = document.getElementById('rmTypeSelect');
            (data.types || []).forEach(function(t) {
                typeSelect.innerHTML += '<option value="' + t + '">' + t + '</option>';
            });
            loadRmNameOptions('');
        })
        .catch(function(err) { console.error('Error RM filters:', err); });
}

function loadRmNameOptions(type) {
    var nameSelect = document.getElementById('rmNameSelect');
    nameSelect.innerHTML = '<option value="">All Materials</option>';
    var names = (type && window._rmTypeNames && window._rmTypeNames[type])
        ? window._rmTypeNames[type]
        : (window._rmAllNames || []);
    names.forEach(function(n) {
        nameSelect.innerHTML += '<option value="' + n + '">' + n + '</option>';
    });
}

// =============================================
// UPDATE DAILY CHART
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
// UPDATE RM LEVEL CHART
// =============================================
function updateRmLevelChart(data) {
    if (!window.rmLevelChart) return;

    var stock    = (data.stock    || []).map(function(v) { return parseFloat(v) || 0; });
    var os       = (data.os       || []).map(function(v) { return parseFloat(v) || 0; });
    var reserved = (data.reserved || []).map(function(v) { return parseFloat(v) || 0; });
    var maxUse   = (data.max_use  || []).map(function(v) { return parseFloat(v) || 0; });
    var avgUse   = (data.avg_use  || []).map(function(v) { return parseFloat(v) || 0; });
    var minUse   = (data.min_use  || []).map(function(v) { return parseFloat(v) || 0; });

    var totalStock    = stock.reduce(function(a, b)    { return a + b; }, 0);
    var totalOs       = os.reduce(function(a, b)       { return a + b; }, 0);
    var totalReserved = reserved.reduce(function(a, b) { return a + b; }, 0);

    var valMin = minUse.reduce(function(a, b) { return a + b; }, 0);
    var valAvg = avgUse.reduce(function(a, b) { return a + b; }, 0);
    var valMax = maxUse.reduce(function(a, b) { return a + b; }, 0);

    window.rmLevelChart.data.labels           = ['Stock', 'Reserved', 'OS'];
    window.rmLevelChart.data.datasets[0].data = [totalStock, totalReserved, totalOs];
    window.rmLevelChart.data.datasets[0].backgroundColor = [
        'rgba(59,130,246,0.7)',
        'rgba(168,85,247,0.7)',
        'rgba(249,115,22,0.7)',
    ];
    window.rmLevelChart.data.datasets[0].borderColor = [
        'rgba(59,130,246,1)',
        'rgba(168,85,247,1)',
        'rgba(249,115,22,1)',
    ];

    window.rmLevelChart.options.plugins.annotation = {
        annotations: {
            maxLine: {
                type: 'line', yMin: valMax, yMax: valMax,
                borderColor: 'rgba(239,68,68,1)', borderWidth: 2, borderDash: [6,3],
                label: { display: true, content: 'Max: ' + parseFloat(valMax).toFixed(2), position: 'start', backgroundColor: 'rgba(239,68,68,0.85)', color: 'white', font: { size: 11, weight: 'bold' }, padding: 4, yAdjust: -12 }
            },
            avgLine: {
                type: 'line', yMin: valAvg, yMax: valAvg,
                borderColor: 'rgba(234,179,8,1)', borderWidth: 2, borderDash: [6,3],
                label: { display: true, content: 'Avg: ' + parseFloat(valAvg).toFixed(2), position: 'center', backgroundColor: 'rgba(234,179,8,0.85)', color: 'white', font: { size: 11, weight: 'bold' }, padding: 4, yAdjust: -12 }
            },
            minLine: {
                type: 'line', yMin: valMin, yMax: valMin,
                borderColor: 'rgba(34,197,94,1)', borderWidth: 2, borderDash: [6,3],
                label: { display: true, content: 'Min: ' + parseFloat(valMin).toFixed(2), position: 'end', backgroundColor: 'rgba(34,197,94,0.85)', color: 'white', font: { size: 11, weight: 'bold' }, padding: 4, yAdjust: -12 }
            }
        }
    };

    window.rmLevelChart.update();
    console.log('RM Level - Stock:', totalStock, 'OS:', totalOs, 'Reserved:', totalReserved, 'Min:', valMin, 'Avg:', valAvg, 'Max:', valMax);
}

</script>
{{-- resources/views/dashboard/partials/charts.blade.php --}}

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

    {{-- ROW 1: TOP 5 WINNERS & LOSERS --}}
    
    {{-- TABLE 1: TOP 5 CUSTOMER WINNERS --}}
    <div class="bg-gradient-to-br from-green-50 to-green-100 dark:from-slate-800 dark:to-slate-700 p-6 rounded-2xl shadow-xl border border-green-200 dark:border-slate-600">
        <div class="flex items-center justify-between mb-5">
            <div class="flex items-center">
                <div class="bg-green-500 p-3 rounded-xl mr-4 shadow-lg">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-800 dark:text-white">Top 5 Winners</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Customers exceeding budget</p>
                </div>
            </div>
            <span class="text-sm font-semibold text-green-700 dark:text-green-400 bg-green-200 dark:bg-green-900 px-3 py-1 rounded-full">IDR</span>
        </div>
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-inner overflow-hidden" style="max-height: 400px; overflow-y: auto;">
            <table class="w-full text-sm">
                <thead class="bg-green-100 dark:bg-slate-700 sticky top-0">
                    <tr>
                        <th class="px-4 py-3 text-left text-gray-700 dark:text-gray-300 font-semibold">Customer</th>
                        <th class="px-4 py-3 text-right text-gray-700 dark:text-gray-300 font-semibold">Actual</th>
                        <th class="px-4 py-3 text-right text-gray-700 dark:text-gray-300 font-semibold">Budget</th>
                        <th class="px-4 py-3 text-right text-gray-700 dark:text-gray-300 font-semibold">Achievement</th>
                    </tr>
                </thead>
                <tbody id="winnersTableBody" class="divide-y divide-gray-200 dark:divide-slate-600"></tbody>
            </table>
        </div>
    </div>

    {{-- TABLE 2: TOP 5 CUSTOMER LOSERS --}}
    <div class="bg-gradient-to-br from-red-50 to-red-100 dark:from-slate-800 dark:to-slate-700 p-6 rounded-2xl shadow-xl border border-red-200 dark:border-slate-600">
        <div class="flex items-center justify-between mb-5">
            <div class="flex items-center">
                <div class="bg-red-500 p-3 rounded-xl mr-4 shadow-lg">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0v-8m0 8l-8-8-4 4-6-6"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-800 dark:text-white">Top 5 Losers</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Customers below budget</p>
                </div>
            </div>
            <span class="text-sm font-semibold text-red-700 dark:text-red-400 bg-red-200 dark:bg-red-900 px-3 py-1 rounded-full">IDR</span>
        </div>
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-inner overflow-hidden" style="max-height: 400px; overflow-y: auto;">
            <table class="w-full text-sm">
                <thead class="bg-red-100 dark:bg-slate-700 sticky top-0">
                    <tr>
                        <th class="px-4 py-3 text-left text-gray-700 dark:text-gray-300 font-semibold">Customer</th>
                        <th class="px-4 py-3 text-right text-gray-700 dark:text-gray-300 font-semibold">Actual</th>
                        <th class="px-4 py-3 text-right text-gray-700 dark:text-gray-300 font-semibold">Budget</th>
                        <th class="px-4 py-3 text-right text-gray-700 dark:text-gray-300 font-semibold">Achievement</th>
                    </tr>
                </thead>
                <tbody id="losersTableBody" class="divide-y divide-gray-200 dark:divide-slate-600"></tbody>
            </table>
        </div>
    </div>

    {{-- ROW 2: SALES PERFORMANCE & PRODUCTION TARGET VS RESULT --}}

    {{-- CHART 3: SALES PERFORMANCE (Bar + Line combination) --}}
    <div class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-slate-800 dark:to-slate-700 p-6 rounded-2xl shadow-xl border border-blue-200 dark:border-slate-600">
        <div class="flex items-center mb-5">
            <div class="bg-blue-500 p-3 rounded-xl mr-4 shadow-lg">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <div>
                <h3 class="text-xl font-bold text-gray-800 dark:text-white">Sales Performance</h3>
                <p class="text-sm text-gray-600 dark:text-gray-300">Budget (line) vs Actual Sales (bar)</p>
            </div>
        </div>
        <div class="bg-white dark:bg-slate-800 p-4 rounded-xl shadow-inner" style="position: relative; height: 350px;">
            <canvas id="dashSalesPerformanceChart"></canvas>
        </div>
    </div>

    {{-- CHART 4: PRODUCTION TARGET VS RESULT (Bar + Line combination) --}}
    <div class="bg-gradient-to-br from-green-50 to-green-100 dark:from-slate-800 dark:to-slate-700 p-6 rounded-2xl shadow-xl border border-green-200 dark:border-slate-600">
        <div class="flex items-center mb-5">
            <div class="bg-green-500 p-3 rounded-xl mr-4 shadow-lg">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <div>
                <h3 class="text-xl font-bold text-gray-800 dark:text-white">Production Target vs Result</h3>
                <p class="text-sm text-gray-600 dark:text-gray-300">Target (line) vs Result (bar)</p>
            </div>
        </div>
        <div class="bg-white dark:bg-slate-800 p-4 rounded-xl shadow-inner" style="position: relative; height: 350px;">
            <canvas id="dashTargetVsResultChart"></canvas>
        </div>
    </div>

    {{-- ROW 3: INVENTORY SUMMARY & LOW GM% TABLE --}}

    {{-- CHART 5: INVENTORY SUMMARY --}}
    <div class="bg-gradient-to-br from-purple-50 to-purple-100 dark:from-slate-800 dark:to-slate-700 p-6 rounded-2xl shadow-xl border border-purple-200 dark:border-slate-600">
        <div class="flex items-center justify-between mb-5">
            <div class="flex items-center">
                <div class="bg-purple-500 p-3 rounded-xl mr-4 shadow-lg">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-800 dark:text-white">Inventory Summary</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Stock by form (Amount based)</p>
                </div>
            </div>
            <span class="text-sm font-semibold text-purple-700 dark:text-purple-400 bg-purple-200 dark:bg-purple-900 px-3 py-1 rounded-full">AMT</span>
        </div>
        <div class="grid grid-cols-3 gap-3 mb-4">
            <div class="bg-white dark:bg-slate-800 p-3 rounded-xl shadow-inner text-center">
                <p class="text-sm font-semibold text-purple-600 dark:text-purple-400 mb-1">PCS</p>
                <p id="inventoryTotalPCS" class="text-xl font-bold text-purple-600 dark:text-purple-400">0</p>
            </div>
            <div class="bg-white dark:bg-slate-800 p-3 rounded-xl shadow-inner text-center">
                <p class="text-sm font-semibold text-purple-600 dark:text-purple-400 mb-1">LITER</p>
                <p id="inventoryTotalLTR" class="text-xl font-bold text-purple-600 dark:text-purple-400">0</p>
            </div>
            <div class="bg-white dark:bg-slate-800 p-3 rounded-xl shadow-inner text-center">
                <p class="text-sm font-semibold text-purple-600 dark:text-purple-400 mb-1">KILOGRAM</p>
                <p id="inventoryTotalKGM" class="text-xl font-bold text-purple-600 dark:text-purple-400">0</p>
            </div>
        </div>
        <div class="bg-white dark:bg-slate-800 p-4 rounded-xl shadow-inner" style="position: relative; height: 280px;">
            <canvas id="dashInventoryChart"></canvas>
        </div>
    </div>

    {{-- TABLE 6: SALES GM% < 5% --}}
    <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 dark:from-slate-800 dark:to-slate-700 p-6 rounded-2xl shadow-xl border border-yellow-200 dark:border-slate-600">
        <div class="flex items-center justify-between mb-5">
            <div class="flex items-center">
                <div class="bg-yellow-500 p-3 rounded-xl mr-4 shadow-lg">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-800 dark:text-white">Sales GM% < 5%</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Low margin alert</p>
                </div>
            </div>
            <span class="text-sm font-semibold text-yellow-700 dark:text-yellow-400 bg-yellow-200 dark:bg-yellow-900 px-3 py-1 rounded-full">WARNING</span>
        </div>
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-inner overflow-hidden" style="max-height: 400px; overflow-y: auto;">
            <table class="w-full text-xs">
                <thead class="bg-yellow-100 dark:bg-slate-700 sticky top-0">
                    <tr>
                        <th class="px-2 py-2 text-left text-gray-700 dark:text-gray-300 font-semibold">Customer</th>
                        <th class="px-2 py-2 text-left text-gray-700 dark:text-gray-300 font-semibold">Product</th>
                        <th class="px-2 py-2 text-right text-gray-700 dark:text-gray-300 font-semibold">Qty</th>
                        <th class="px-2 py-2 text-right text-gray-700 dark:text-gray-300 font-semibold">Amount</th>
                        <th class="px-2 py-2 text-right text-gray-700 dark:text-gray-300 font-semibold">GM</th>
                        <th class="px-2 py-2 text-right text-gray-700 dark:text-gray-300 font-semibold">GM%</th>
                    </tr>
                </thead>
                <tbody id="lowGmTableBody" class="divide-y divide-gray-200 dark:divide-slate-600"></tbody>
            </table>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0/dist/chartjs-plugin-datalabels.min.js"></script>

<script>
let dashSalesPerformanceChart, dashInventoryChart, dashTargetVsResultChart;

// ========== PLUGIN: CENTER TEXT FOR DOUGHNUT ==========
const centerTextPlugin = {
    id: 'centerText',
    afterDatasetsDraw(chart) {
        if (chart.config.type !== 'doughnut') return;
        const { ctx, chartArea: { width, height } } = chart;
        ctx.save();
        const total = chart.data.datasets[0].data.reduce((a, b) => a + b, 0);
        ctx.font = 'bold 24px sans-serif';
        ctx.fillStyle = '#8b5cf6';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText(formatCurrencyShortNoPrefix(total), width / 2, height / 2 - 10);
        ctx.font = '12px sans-serif';
        ctx.fillStyle = '#6b7280';
        ctx.fillText('Total Amount', width / 2, height / 2 + 12);
        ctx.restore();
    }
};

// ========== HELPERS — didefinisikan SEBELUM DOMContentLoaded ==========
window.formatCurrencyShortNoPrefix = function(num) {
    if (!num) return '0';
    const a = Math.abs(num);
    if (a >= 1e9) return (num / 1e9).toFixed(1) + 'B';
    if (a >= 1e6) return (num / 1e6).toFixed(1) + 'M';
    if (a >= 1e3) return (num / 1e3).toFixed(1) + 'K';
    return Number(num).toFixed(0);
};
window.formatCurrencyNoPrefix = function(num) {
    if (!num) return '0';
    return Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
};
window.formatCurrency = window.formatCurrency || function(num) {
    if (!num) return '0';
    return Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
};
window.formatNumber = window.formatNumber || window.formatCurrency;

// ========== HELPER: shared combo chart options ==========
function buildComboOptions(yTickFmt, tooltipFmt) {
    return {
        responsive: true,
        maintainAspectRatio: false,
        interaction: { mode: 'index', intersect: false },
        plugins: {
            legend: {
                display: true,
                position: 'top',
                labels: {
                    font: { size: 13, weight: '600' },
                    padding: 15,
                    usePointStyle: true,
                    // ✅ sembunyikan label garis patokan 100% dari legend
                    filter: (item) => !item.text.endsWith('100%')
                }
            },
            tooltip: {
                callbacks: {
                    label: (ctx) => {
                        // dataset index 2 (titik achievement) & 3 (patokan 100%) = persentase
                        if (ctx.datasetIndex === 2 || ctx.datasetIndex === 3) {
                            const v = ctx.parsed.y;
                            return ctx.dataset.label + ': ' + (v !== null && v !== undefined ? v.toFixed(1) + '%' : '-');
                        }
                        if (!ctx.parsed || ctx.parsed.y === undefined) return null;
                        return ctx.dataset.label + ': ' + tooltipFmt(ctx.parsed.y);
                    }
                }
            },
            datalabels: {
                display: (ctx) => {
                    if (ctx.datasetIndex !== 0) return false;
                    if (!ctx.parsed || ctx.parsed.y === undefined || ctx.parsed.y === null) return false;
                    return ctx.parsed.y > 0;
                },
                color: '#fff',
                font: { weight: 'bold', size: 9 },
                formatter: (v) => (v && v > 0) ? formatCurrencyShortNoPrefix(v) : '',
                anchor: 'center',
                align: 'center',
            }
        },
        scales: {
            // ✅ Y kiri: Amount (bar + line budget/target)
            y: {
                type: 'linear',
                position: 'left',
                beginAtZero: true,
                ticks: { callback: (v) => yTickFmt(v) },
                grid: { drawOnChartArea: true }
            },
            // ✅ Y kanan: Persentase achievement + patokan 100%
            y2: {
                type: 'linear',
                position: 'right',
                beginAtZero: true,
                ticks: {
                    callback: (v) => v + '%',
                    font: { size: 10 }
                },
                grid: { drawOnChartArea: false },
                title: {
                    display: true,
                    text: 'Achievement %',
                    font: { size: 10 }
                }
            },
            x: {}
        },
        layout: { padding: { top: 20 } }
    };
}

Chart.register(ChartDataLabels, centerTextPlugin);

document.addEventListener('DOMContentLoaded', function() {

    // ========== CHART 3: SALES PERFORMANCE ==========
    // Actual Sales = BAR (biru), Budget = LINE tegas (data asli), Achievement% = TITIK, Patokan 100% = garis kuning
    dashSalesPerformanceChart = new Chart(document.getElementById('dashSalesPerformanceChart'), {
        type: 'bar',
        data: {
            labels: [],
            datasets: [
                {
                    // ✅ Actual Sales = BAR
                    type: 'bar',
                    label: 'Actual Sales',
                    data: [],
                    backgroundColor: 'rgba(22, 158, 249, 0.75)',
                    borderColor: 'rgba(12, 182, 234, 0.9)',
                    borderWidth: 1,
                    borderRadius: 4,
                    barPercentage: 0.6,
                    categoryPercentage: 0.8,
                    order: 2,
                    yAxisID: 'y',
                },
                {
                    // ✅ Budget = LINE (merah, tegas/lurus, data asli)
                    type: 'line',
                    label: 'Budget',
                    data: [],
                    borderColor: 'rgba(255, 60, 60, 1)',
                    backgroundColor: 'rgba(255, 60, 60, 0.1)',
                    borderWidth: 2,
                    pointBackgroundColor: 'rgba(255, 60, 60, 1)',
                    pointRadius: 2,
                    pointHoverRadius: 4,
                    fill: false,
                    tension: 0,
                    order: 1,
                    yAxisID: 'y',
                },
                {
                    // ✅ Achievement % = TITIK SAJA (kuning), tanpa garis penghubung
                    type: 'line',
                    label: 'Achievement %',
                    data: [],
                    showLine: false,
                    borderColor: 'rgba(234, 179, 8, 1)',
                    backgroundColor: 'rgba(234, 179, 8, 1)',
                    borderWidth: 0,
                    pointBackgroundColor: 'rgba(234, 179, 8, 1)',
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    fill: false,
                    tension: 0,
                    order: 0,
                    yAxisID: 'y2',
                },
                {
                    // ✅ Garis Patokan 100% (kuning putus-putus, tanpa label di legend) — Y kanan
                    type: 'line',
                    label: 'Budget 100%',
                    data: [],
                    borderColor: 'rgba(250, 204, 21, 1)',
                    backgroundColor: 'rgba(250, 204, 21, 0.05)',
                    borderWidth: 2,
                    borderDash: [6, 4],
                    pointRadius: 0,
                    pointHoverRadius: 0,
                    fill: false,
                    tension: 0,
                    order: 3,
                    yAxisID: 'y2',
                }
            ]
        },
        options: buildComboOptions(formatCurrencyShortNoPrefix, formatCurrencyNoPrefix),
        plugins: [ChartDataLabels]
    });

    // ========== CHART 4: PRODUCTION TARGET VS RESULT ==========
    // Result = BAR (hijau), Target = LINE tegas (data asli), Achievement% = TITIK, Patokan 100% = garis kuning
    dashTargetVsResultChart = new Chart(document.getElementById('dashTargetVsResultChart'), {
        type: 'bar',
        data: {
            labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
            datasets: [
                {
                    // ✅ Result = BAR
                    type: 'bar',
                    label: 'Result',
                    data: [],
                    backgroundColor: 'rgba(34, 197, 94, 0.75)',
                    borderColor: 'rgba(22, 163, 74, 1)',
                    borderWidth: 1,
                    borderRadius: 4,
                    barPercentage: 0.6,
                    categoryPercentage: 0.8,
                    order: 2,
                    yAxisID: 'y',
                },
                {
                    // ✅ Target = LINE (merah, tegas/lurus, data asli)
                    type: 'line',
                    label: 'Target',
                    data: [],
                    borderColor: 'rgba(255, 60, 60, 1)',
                    backgroundColor: 'rgba(255, 60, 60, 0.1)',
                    borderWidth: 2,
                    pointBackgroundColor: 'rgba(255, 60, 60, 1)',
                    pointRadius: 2,
                    pointHoverRadius: 4,
                    fill: false,
                    tension: 0,
                    order: 1,
                    yAxisID: 'y',
                },
                {
                    // ✅ Achievement % = TITIK SAJA (kuning), tanpa garis penghubung
                    type: 'line',
                    label: 'Achievement %',
                    data: [],
                    showLine: false,
                    borderColor: 'rgba(234, 179, 8, 1)',
                    backgroundColor: 'rgba(234, 179, 8, 1)',
                    borderWidth: 0,
                    pointBackgroundColor: 'rgba(234, 179, 8, 1)',
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    fill: false,
                    tension: 0,
                    order: 0,
                    yAxisID: 'y2',
                },
                {
                    // ✅ Garis Patokan 100% (kuning putus-putus, tanpa label di legend) — Y kanan
                    type: 'line',
                    label: 'Target 100%',
                    data: [],
                    borderColor: 'rgba(250, 204, 21, 1)',
                    backgroundColor: 'rgba(250, 204, 21, 0.05)',
                    borderWidth: 2,
                    borderDash: [6, 4],
                    pointRadius: 0,
                    pointHoverRadius: 0,
                    fill: false,
                    tension: 0,
                    order: 3,
                    yAxisID: 'y2',
                }
            ]
        },
        options: buildComboOptions(formatCurrency, formatCurrency),
        plugins: [ChartDataLabels]
    });

    // ========== CHART 5: INVENTORY DOUGHNUT ==========
    dashInventoryChart = new Chart(document.getElementById('dashInventoryChart'), {
        type: 'doughnut',
        data: {
            labels: [],
            datasets: [{
                data: [],
                backgroundColor: [
                    'rgba(59,130,246,0.8)','rgba(34,197,94,0.8)','rgba(249,115,22,0.8)',
                    'rgba(139,92,246,0.8)','rgba(236,72,153,0.8)','rgba(245,158,11,0.8)'
                ],
                borderWidth: 3,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'right',
                    labels: {
                        font: { size: 10 }, padding: 8,
                        generateLabels: (chart) => {
                            const data = chart.data;
                            if (!data.labels.length) return [];
                            const total = data.datasets[0].data.reduce((a, b) => a + b, 0);
                            return data.labels.map((label, i) => {
                                const val = data.datasets[0].data[i];
                                const pct = total > 0 ? ((val / total) * 100).toFixed(1) : 0;
                                return { text: `${label} (${pct}%)`, fillStyle: data.datasets[0].backgroundColor[i], hidden: false, index: i };
                            });
                        }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: (ctx) => {
                            const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                            const pct = total > 0 ? ((ctx.parsed / total) * 100).toFixed(1) : 0;
                            return `${ctx.label}: ${formatCurrency(ctx.parsed)} (${pct}%)`;
                        }
                    }
                },
                datalabels: { display: false }
            },
            cutout: '65%'
        }
    });
});

// helpers already defined above

// ========== UPDATE CHARTS ==========
window.updateDashboardCharts = function(data) {
    if (!data?.charts) return;

    // Winners table
    if (data.charts.customer_performance?.winners) {
        const tbody = document.getElementById('winnersTableBody');
        tbody.innerHTML = '';
        data.charts.customer_performance.winners.forEach(item => {
            const tr = document.createElement('tr');
            tr.className = 'hover:bg-green-50 dark:hover:bg-slate-700';
            const color = item.achievement >= 1 ? 'text-green-600' : 'text-gray-600';
            tr.innerHTML = `
                <td class="px-4 py-2 text-gray-800 dark:text-gray-200">${item.customer_name}</td>
                <td class="px-4 py-2 text-right text-gray-800 dark:text-gray-200">${formatCurrency(item.actual)}</td>
                <td class="px-4 py-2 text-right text-gray-600 dark:text-gray-400">${formatCurrency(item.budget)}</td>
                <td class="px-4 py-2 text-right font-bold ${color}">${formatCurrency(item.achievement)}</td>`;
            tbody.appendChild(tr);
        });
    }

    // Losers table
    if (data.charts.customer_performance?.losers) {
        const tbody = document.getElementById('losersTableBody');
        tbody.innerHTML = '';
        data.charts.customer_performance.losers.forEach(item => {
            const tr = document.createElement('tr');
            tr.className = 'hover:bg-red-50 dark:hover:bg-slate-700';
            const color = item.achievement < 1 ? 'text-red-600' : 'text-gray-600';
            tr.innerHTML = `
                <td class="px-4 py-2 text-gray-800 dark:text-gray-200">${item.customer_name}</td>
                <td class="px-4 py-2 text-right text-gray-800 dark:text-gray-200">${formatCurrency(item.actual)}</td>
                <td class="px-4 py-2 text-right text-gray-600 dark:text-gray-400">${formatCurrency(item.budget)}</td>
                <td class="px-4 py-2 text-right font-bold ${color}">${formatCurrency(item.achievement)}</td>`;
            tbody.appendChild(tr);
        });
    }

    // Low GM% table
    if (data.charts.low_gm_sales) {
        const tbody = document.getElementById('lowGmTableBody');
        tbody.innerHTML = '';
        if (!data.charts.low_gm_sales.length) {
            tbody.innerHTML = '<tr><td colspan="6" class="px-4 py-4 text-center text-gray-500">No low GM% sales data</td></tr>';
        } else {
            data.charts.low_gm_sales.forEach(item => {
                const tr = document.createElement('tr');
                tr.className = 'hover:bg-yellow-50 dark:hover:bg-slate-700';
                const gmColor = item.gm_percent < 3 ? 'text-red-600 font-bold' : 'text-yellow-600';
                tr.innerHTML = `
                    <td class="px-2 py-2 text-gray-800 dark:text-gray-200">${item.customer_name}</td>
                    <td class="px-2 py-2 text-gray-800 dark:text-gray-200">${item.product_name}</td>
                    <td class="px-2 py-2 text-right text-gray-800 dark:text-gray-200">${item.qty.toFixed(2)}</td>
                    <td class="px-2 py-2 text-right text-gray-800 dark:text-gray-200">${item.amount.toFixed(2)}</td>
                    <td class="px-2 py-2 text-right text-gray-800 dark:text-gray-200">${item.gm.toFixed(2)}</td>
                    <td class="px-2 py-2 text-right font-bold ${gmColor}">${item.gm_percent.toFixed(2)}%</td>`;
                tbody.appendChild(tr);
            });
        }
    }

    // ✅ Sales Performance: dataset[0]=Actual(bar), [1]=Budget(line tegas), [2]=Achievement%(titik), [3]=Patokan 100%
    if (data.charts.sales_performance && dashSalesPerformanceChart) {
        const salesArr  = data.charts.sales_performance.sales  || [];
        const budgetArr = data.charts.sales_performance.budget || [];
        const labelsArr = data.charts.sales_performance.labels || [];

        // Hitung % per bulan: (actual / budget) * 100, null kalau budget = 0
        const salesPct = budgetArr.map((bud, i) =>
            bud > 0 ? parseFloat(((salesArr[i] || 0) / bud * 100).toFixed(1)) : null
        );

        dashSalesPerformanceChart.data.labels           = labelsArr;
        dashSalesPerformanceChart.data.datasets[0].data = salesArr;
        dashSalesPerformanceChart.data.datasets[1].data = budgetArr;
        dashSalesPerformanceChart.data.datasets[2].data = salesPct;
        dashSalesPerformanceChart.data.datasets[3].data = labelsArr.map(() => 100);
        dashSalesPerformanceChart.update();
    }

    // ✅ Production: dataset[0]=Result(bar), [1]=Target(line tegas), [2]=Achievement%(titik), [3]=Patokan 100%
    if (data.charts.production_target_vs_result && dashTargetVsResultChart) {
        const targets = [], results = [];
        for (let i = 1; i <= 12; i++) {
            targets.push(data.charts.production_target_vs_result[i]?.target || 0);
            results.push(data.charts.production_target_vs_result[i]?.result || 0);
        }

        // Hitung % per bulan
        const prodPct = targets.map((tgt, i) =>
            tgt > 0 ? parseFloat((results[i] / tgt * 100).toFixed(1)) : null
        );

        dashTargetVsResultChart.data.datasets[0].data = results;
        dashTargetVsResultChart.data.datasets[1].data = targets;
        dashTargetVsResultChart.data.datasets[2].data = prodPct;
        dashTargetVsResultChart.data.datasets[3].data = targets.map(() => 100);
        dashTargetVsResultChart.update();
    }

    // Inventory doughnut
    if (data.charts.inventory && dashInventoryChart) {
        dashInventoryChart.data.labels              = data.charts.inventory.labels;
        dashInventoryChart.data.datasets[0].data    = data.charts.inventory.amt;
        dashInventoryChart.update();
        document.getElementById('inventoryTotalPCS').innerText = formatCurrency(data.charts.inventory.total_pcs || 0);
        document.getElementById('inventoryTotalLTR').innerText = formatCurrency(data.charts.inventory.total_l   || 0);
        document.getElementById('inventoryTotalKGM').innerText = formatCurrency(data.charts.inventory.total_kgm || 0);
    }
};
</script>
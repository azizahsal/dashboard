{{-- resources/views/sales/partials/charts.blade.php --}}

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

    {{-- CHART 1: BUDGET VS ACTUAL BY CLASS (Bar + Line combination) --}}
    <div class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-slate-800 dark:to-slate-700 p-6 rounded-2xl shadow-xl border border-blue-200 dark:border-slate-600">
        <div class="flex items-center justify-between mb-5">
            <div class="flex items-center">
                <div class="bg-blue-500 p-3 rounded-xl mr-4 shadow-lg">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-800 dark:text-white">Budget vs Actual</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-300" id="budgetVsActualPeriod">Budget (line) vs Actual Sales (bar)</p>
                </div>
            </div>
            <span class="text-sm font-semibold text-blue-700 dark:text-blue-400 bg-blue-200 dark:bg-blue-900 px-3 py-1 rounded-full">IDR</span>
        </div>
        <div class="bg-white dark:bg-slate-800 p-4 rounded-xl shadow-inner" style="position: relative; height: 400px;">
            <canvas id="salesBudgetVsActualChart"></canvas>
        </div>
    </div>

    {{-- CHART 2: SALES BY CATEGORY (DOUGHNUT) --}}
    <div class="bg-gradient-to-br from-purple-50 to-purple-100 dark:from-slate-800 dark:to-slate-700 p-6 rounded-2xl shadow-xl border border-purple-200 dark:border-slate-600">
        <div class="flex items-center mb-5">
            <div class="bg-purple-500 p-3 rounded-xl mr-4 shadow-lg">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/>
                </svg>
            </div>
            <div>
                <h3 class="text-xl font-bold text-gray-800 dark:text-white">Sales by Category</h3>
                <p class="text-sm text-gray-600 dark:text-gray-300" id="categoryChartSubtitle">Distribution by category</p>
            </div>
        </div>
        <div class="bg-white dark:bg-slate-800 p-4 rounded-xl shadow-inner" style="position: relative; height: 450px;">
            <canvas id="salesByCategoryChart"></canvas>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>

<script>
// ========== HELPER FUNCTIONS ==========
if (typeof formatMillions === 'undefined') {
    window.formatMillions = function(value) {
        if (!value || value === 0) return '0';
        const millions = value / 1000000;
        if (millions >= 1000) return (millions / 1000).toFixed(1) + 'B';
        if (millions >= 1)    return millions.toFixed(0) + 'M';
        if (millions >= 0.1)  return millions.toFixed(1) + 'M';
        return (value / 1000).toFixed(0) + 'K';
    };
}
if (typeof formatCurrency === 'undefined') {
    window.formatCurrency = function(num) {
        if (!num || num === 0) return '0';
        return Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    };
}
if (typeof formatNumber === 'undefined') {
    window.formatNumber = window.formatCurrency;
}

function truncateText(text, maxLength) {
    if (!text) return '';
    return text.length <= maxLength ? text : text.substring(0, maxLength - 3) + '...';
}

function generateColors(count) {
    const colors = [
        'rgba(59,130,246,0.85)','rgba(34,197,94,0.85)','rgba(249,115,22,0.85)',
        'rgba(139,92,246,0.85)','rgba(239,68,68,0.85)','rgba(6,182,212,0.85)',
        'rgba(236,72,153,0.85)','rgba(20,184,166,0.85)','rgba(245,158,11,0.85)',
        'rgba(99,102,241,0.85)',
    ];
    for (let i = colors.length; i < count; i++) {
        colors.push(`hsla(${(i * 137.508) % 360}, 70%, 60%, 0.85)`);
    }
    return colors.slice(0, count);
}

// ========== CENTER TEXT PLUGIN ==========
const centerTextPlugin = {
    id: 'centerText',
    beforeDraw(chart) {
        if (!chart.config.options.plugins.centerText?.display) return;
        const ctx = chart.ctx;
        const cx  = (chart.chartArea.left + chart.chartArea.right) / 2;
        const cy  = (chart.chartArea.top  + chart.chartArea.bottom) / 2;
        ctx.save();
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.font = 'bold 28px Arial';
        ctx.fillStyle = chart.config.options.plugins.centerText.color || '#1f2937';
        ctx.fillText(chart.config.options.plugins.centerText.text, cx, cy - 10);
        ctx.font = '12px Arial';
        ctx.fillStyle = '#6b7280';
        ctx.fillText(chart.config.options.plugins.centerText.label || 'Total', cx, cy + 15);
        ctx.restore();
    }
};

let salesBudgetVsActualChart, salesByCategoryChart;

document.addEventListener('DOMContentLoaded', function() {

    Chart.register(centerTextPlugin);

    // ========== CHART 1: BUDGET VS ACTUAL — Bar + Line + Titik% + Patokan 100% ==========
    salesBudgetVsActualChart = new Chart(document.getElementById('salesBudgetVsActualChart'), {
        type: 'bar',
        data: {
            labels: [],
            datasets: [
                {
                    // ✅ Actual Sales = BAR (orange)
                    type: 'bar',
                    label: 'Actual Sales',
                    data: [],
                    backgroundColor: 'rgba(59, 130, 246, 1)',
                    borderColor: 'rgba(59, 130, 246, 1)',
                    borderWidth: 1,
                    borderRadius: 4,
                    barPercentage: 0.6,
                    categoryPercentage: 0.8,
                    order: 2,
                    yAxisID: 'y',
                },
                {
                    // ✅ Budget = LINE (biru, tegas/lurus, data asli)
                    type: 'line',
                    label: 'Budget',
                    data: [],
                    borderColor: 'rgba(255, 60, 60, 1)',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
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
        options: {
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
                        filter: (item) => item.text !== 'Budget 100%'
                    }
                },
                tooltip: {
                    callbacks: {
                        label: (ctx) => {
                            if (ctx.datasetIndex === 2 || ctx.datasetIndex === 3) {
                                const v = ctx.parsed.y;
                                return ctx.dataset.label + ': ' + (v !== null && v !== undefined ? v.toFixed(1) + '%' : '-');
                            }
                            if (!ctx.parsed || ctx.parsed.y === undefined) return null;
                            return ctx.dataset.label + ': ' + formatCurrency(ctx.parsed.y);
                        }
                    }
                },
                datalabels: {
                    display: (ctx) => {
                        if (ctx.datasetIndex !== 0) return false;
                        if (!ctx.parsed || ctx.parsed.y == null) return false;
                        return ctx.parsed.y > 0;
                    },
                    color: '#fff',
                    font: { weight: 'bold', size: 9 },
                    formatter: (v) => v > 0 ? formatMillions(v) : '',
                    anchor: 'center',
                    align: 'center',
                }
            },
            scales: {
                // Y kiri: Amount
                y: {
                    type: 'linear',
                    position: 'left',
                    beginAtZero: true,
                    ticks: { callback: (v) => formatMillions(v) },
                    grid: { drawOnChartArea: true }
                },
                // Y kanan: Persentase achievement
                y2: {
                    type: 'linear',
                    position: 'right',
                    beginAtZero: true,
                    ticks: { callback: (v) => v + '%', font: { size: 10 } },
                    grid: { drawOnChartArea: false },
                    title: { display: true, text: 'Achievement %', font: { size: 10 } }
                },
                x: {}
            },
            layout: { padding: { top: 20 } }
        },
        plugins: [ChartDataLabels]
    });

    // ========== CHART 2: SALES BY CATEGORY (DOUGHNUT) ==========
    salesByCategoryChart = new Chart(document.getElementById('salesByCategoryChart'), {
        type: 'doughnut',
        data: {
            labels: [],
            datasets: [{
                data: [],
                backgroundColor: [],
                borderColor: '#ffffff',
                borderWidth: 3,
                hoverOffset: 15
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'right',
                    labels: {
                        font: { size: 9, weight: '500' },
                        padding: 6,
                        usePointStyle: true,
                        pointStyle: 'circle',
                        boxWidth: 10,
                        boxHeight: 10,
                        generateLabels(chart) {
                            const data = chart.data;
                            if (!data.labels.length) return [];
                            const total = data.datasets[0].data.reduce((a, b) => a + b, 0);
                            return data.labels.map((label, i) => {
                                const pct = ((data.datasets[0].data[i] / total) * 100).toFixed(1);
                                return {
                                    text: `${truncateText(label, 20)} (${pct}%)`,
                                    fillStyle: data.datasets[0].backgroundColor[i],
                                    hidden: false,
                                    index: i
                                };
                            });
                        }
                    }
                },
                tooltip: {
                    callbacks: {
                        title: (ctx) => ctx[0].label || '',
                        label: (ctx) => {
                            const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                            const pct   = ((ctx.parsed / total) * 100).toFixed(1);
                            return `Sales: ${formatCurrency(ctx.parsed)} (${pct}%)`;
                        }
                    }
                },
                datalabels: { display: false },
                centerText: { display: true, text: '0', label: 'Total Sales', color: '#9333ea' }
            },
            cutout: '65%'
        }
    });
});

// ========== UPDATE CHARTS ==========
function updateSalesCharts(data) {
    if (!data?.charts) { console.error('No chart data received'); return; }

    // CHART 1: Budget vs Actual
    if (data.charts.budget_vs_actual && salesBudgetVsActualChart) {
        const bva       = data.charts.budget_vs_actual;
        const actualArr = bva.actual  || [];
        const budgetArr = bva.budget  || [];

        // Hitung % per label: (actual / budget) * 100
        const pctArr = budgetArr.map((bud, i) =>
            bud > 0 ? parseFloat(((actualArr[i] || 0) / bud * 100).toFixed(1)) : null
        );

        salesBudgetVsActualChart.data.labels           = bva.labels || [];
        salesBudgetVsActualChart.data.datasets[0].data = actualArr;
        salesBudgetVsActualChart.data.datasets[1].data = budgetArr;
        salesBudgetVsActualChart.data.datasets[2].data = pctArr;
        salesBudgetVsActualChart.data.datasets[3].data = (bva.labels || []).map(() => 100);
        salesBudgetVsActualChart.update();

        if (bva.periodLabel) {
            document.getElementById('budgetVsActualPeriod').innerText = bva.periodLabel;
        }
    }

    // CHART 2: Sales by Category
    if (data.charts.category && salesByCategoryChart) {
        const labels = data.charts.category.labels || [];
        const values = data.charts.category.data   || [];
        const total  = data.charts.category.total  || 0;
        const colors = generateColors(labels.length);

        document.getElementById('categoryChartSubtitle').innerText =
            labels.length > 0 ? `Top ${labels.length} categories` : 'Distribution by category';

        salesByCategoryChart.data.labels                          = labels;
        salesByCategoryChart.data.datasets[0].data               = values;
        salesByCategoryChart.data.datasets[0].backgroundColor    = colors;
        salesByCategoryChart.options.plugins.centerText.text      = formatCurrency(total);
        salesByCategoryChart.update();
    }
}
</script>
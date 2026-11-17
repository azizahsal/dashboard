{{-- resources/views/production/partials/charts.blade.php --}}

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

    {{-- CHART 1: PRODUCTION BY FACTORY (Bar + Line combination) --}}
    <div class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-slate-800 dark:to-slate-700 p-6 rounded-2xl shadow-xl border border-blue-200 dark:border-slate-600">
        <div class="flex items-center mb-5">
            <div class="bg-blue-500 p-3 rounded-xl mr-4 shadow-lg">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </div>
            <div>
                <h3 class="text-xl font-bold text-gray-800 dark:text-white">Production by Factory</h3>
                <p class="text-sm text-gray-600 dark:text-gray-300">Target (line) vs Result (bar)</p>
            </div>
        </div>
        <div class="bg-white dark:bg-slate-800 p-4 rounded-xl shadow-inner" style="position: relative; height: 350px;">
            <canvas id="prodByFactoryChart"></canvas>
        </div>
    </div>

    {{-- CHART 2: PRODUCTION BY MACHINE --}}
    <div class="bg-gradient-to-br from-purple-50 to-purple-100 dark:from-slate-800 dark:to-slate-700 p-6 rounded-2xl shadow-xl border border-purple-200 dark:border-slate-600">
        <div class="flex items-center mb-5">
            <div class="bg-purple-500 p-3 rounded-xl mr-4 shadow-lg">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                </svg>
            </div>
            <div>
                <h3 class="text-xl font-bold text-gray-800 dark:text-white">Production by Machine</h3>
                <p class="text-sm text-gray-600 dark:text-gray-300">Top 10 machines</p>
            </div>
        </div>
        <div class="bg-white dark:bg-slate-800 p-4 rounded-xl shadow-inner" style="position: relative; height: 350px;">
            <canvas id="prodByMachineChart"></canvas>
        </div>
    </div>

</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

    {{-- CHART 3: PRODUCTION BY FORM (DOUGHNUT) --}}
    <div class="bg-gradient-to-br from-orange-50 to-orange-100 dark:from-slate-800 dark:to-slate-700 p-6 rounded-2xl shadow-xl border border-orange-200 dark:border-slate-600">
        <div class="flex items-center mb-5">
            <div class="bg-orange-500 p-3 rounded-xl mr-4 shadow-lg">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/>
                </svg>
            </div>
            <div>
                <h3 class="text-xl font-bold text-gray-800 dark:text-white">Production by Form</h3>
                <p class="text-sm text-gray-600 dark:text-gray-300">Result quantity by form</p>
            </div>
        </div>
        <div class="bg-white dark:bg-slate-800 p-4 rounded-xl shadow-inner" style="position: relative; height: 350px;">
            <canvas id="prodByFormChart"></canvas>
        </div>
    </div>

    {{-- CHART 4: PRODUCTION BY CATEGORY (DOUGHNUT) --}}
    <div class="bg-gradient-to-br from-teal-50 to-teal-100 dark:from-slate-800 dark:to-slate-700 p-6 rounded-2xl shadow-xl border border-teal-200 dark:border-slate-600">
        <div class="flex items-center mb-5">
            <div class="bg-teal-500 p-3 rounded-xl mr-4 shadow-lg">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/>
                </svg>
            </div>
            <div>
                <h3 class="text-xl font-bold text-gray-800 dark:text-white">Production by Category</h3>
                <p class="text-sm text-gray-600 dark:text-gray-300">FG-Solid & FG-Liquid only</p>
            </div>
        </div>
        <div class="bg-white dark:bg-slate-800 p-4 rounded-xl shadow-inner" style="position: relative; height: 350px;">
            <canvas id="prodByCategoryChart"></canvas>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0/dist/chartjs-plugin-datalabels.min.js"></script>

<script>
if (typeof formatCurrency === 'undefined') {
    window.formatCurrency = function(num) {
        if (!num || num === 0) return '0';
        return Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    };
}

let prodByFactoryChart, prodByMachineChart, prodByFormChart, prodByCategoryChart;

// ========== CENTER TEXT PLUGIN ==========
const centerTextPlugin = {
    id: 'centerText',
    afterDatasetsDraw(chart) {
        if (chart.config.type !== 'doughnut') return;
        const { ctx, chartArea: { width, height } } = chart;
        ctx.save();
        const total = chart.data.datasets[0].data.reduce((a, b) => a + b, 0);
        ctx.font = 'bold 28px sans-serif';
        ctx.fillStyle = '#1f2937';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText(formatCurrency(total), width / 2, height / 2 - 10);
        ctx.font = '14px sans-serif';
        ctx.fillStyle = '#6b7280';
        ctx.fillText('Total Production', width / 2, height / 2 + 15);
        ctx.restore();
    }
};

Chart.register(centerTextPlugin);

// ========== COLOR GENERATOR ==========
function generateColors(count) {
    const colors = [
        'rgba(59,130,246,0.85)','rgba(34,197,94,0.85)','rgba(249,115,22,0.85)',
        'rgba(139,92,246,0.85)','rgba(236,72,153,0.85)','rgba(245,158,11,0.85)',
        'rgba(6,182,212,0.85)','rgba(16,185,129,0.85)','rgba(244,63,94,0.85)',
        'rgba(99,102,241,0.85)','rgba(132,204,22,0.85)','rgba(234,179,8,0.85)'
    ];
    for (let i = colors.length; i < count; i++) {
        colors.push(`hsla(${(i * 137.508) % 360}, 70%, 60%, 0.85)`);
    }
    return colors.slice(0, count);
}

// ========== SHARED DOUGHNUT OPTIONS ==========
function buildDoughnutOptions() {
    return {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'right',
                labels: {
                    font: { size: 11 },
                    padding: 12,
                    generateLabels(chart) {
                        const data = chart.data;
                        if (!data.labels.length) return [];
                        const total = data.datasets[0].data.reduce((a, b) => a + b, 0);
                        return data.labels.map((label, i) => {
                            const pct = total > 0 ? ((data.datasets[0].data[i] / total) * 100).toFixed(1) : 0;
                            return { text: `${label} (${pct}%)`, fillStyle: data.datasets[0].backgroundColor[i], hidden: false, index: i };
                        });
                    }
                }
            },
            tooltip: {
                callbacks: {
                    label(ctx) {
                        const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                        const pct   = total > 0 ? ((ctx.parsed / total) * 100).toFixed(1) : 0;
                        return `${ctx.label}: ${formatCurrency(ctx.parsed)} (${pct}%)`;
                    }
                }
            },
            datalabels: { display: false }
        },
        cutout: '65%'
    };
}

document.addEventListener('DOMContentLoaded', function() {

    // ========== CHART 1: PRODUCTION BY FACTORY — Bar + Line + Titik% + Patokan 100% ==========
    prodByFactoryChart = new Chart(document.getElementById('prodByFactoryChart'), {
        type: 'bar',
        data: {
            labels: [],
            datasets: [
                {
                    // ✅ Result = BAR (hijau)
                    type: 'bar',
                    label: 'Result',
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
                        filter: (item) => item.text !== 'Target 100%'
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0,0,0,0.8)',
                    padding: 12,
                    callbacks: {
                        label(ctx) {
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
                    display(ctx) {
                        if (ctx.datasetIndex !== 0) return false;
                        if (!ctx.parsed || ctx.parsed.y == null) return false;
                        return ctx.parsed.y > 0;
                    },
                    color: '#fff',
                    font: { weight: 'bold', size: 10 },
                    formatter: (v) => v > 0 ? formatCurrency(v) : '',
                    anchor: 'center',
                    align: 'center',
                }
            },
            scales: {
                y: {
                    type: 'linear',
                    position: 'left',
                    beginAtZero: true,
                    ticks: { callback: (v) => formatCurrency(v) },
                    grid: { color: 'rgba(0,0,0,0.05)' }
                },
                y2: {
                    type: 'linear',
                    position: 'right',
                    beginAtZero: true,
                    ticks: { callback: (v) => v + '%', font: { size: 10 } },
                    grid: { drawOnChartArea: false },
                    title: { display: true, text: 'Achievement %', font: { size: 10 } }
                },
                x: { grid: { display: false }, ticks: { font: { size: 11 } } }
            },
            layout: { padding: { top: 20 } }
        },
        plugins: [ChartDataLabels]
    });

    // ========== CHART 2: PRODUCTION BY MACHINE (HORIZONTAL BAR) ==========
    prodByMachineChart = new Chart(document.getElementById('prodByMachineChart'), {
        type: 'bar',
        data: {
            labels: [],
            datasets: [{
                label: 'Production',
                data: [],
                backgroundColor: 'rgba(139, 92, 246, 0.8)',
                borderColor: 'rgba(124, 58, 237, 1)',
                borderWidth: 2,
                borderRadius: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            indexAxis: 'y',
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: { label: (ctx) => 'Production: ' + formatCurrency(ctx.parsed.x) }
                },
                datalabels: {
                    color: '#fff',
                    font: { weight: 'bold', size: 11 },
                    formatter: (v) => formatCurrency(v),
                    anchor: 'end',
                    align: 'start',
                    offset: -5
                }
            },
            scales: {
                x: { beginAtZero: true, ticks: { callback: (v) => formatCurrency(v) } }
            }
        },
        plugins: [ChartDataLabels]
    });

    // ========== CHART 3: PRODUCTION BY FORM (DOUGHNUT) ==========
    prodByFormChart = new Chart(document.getElementById('prodByFormChart'), {
        type: 'doughnut',
        data: { labels: [], datasets: [{ data: [], backgroundColor: [], borderColor: '#fff', borderWidth: 3, hoverOffset: 15 }] },
        options: buildDoughnutOptions(),
        plugins: [ChartDataLabels]
    });

    // ========== CHART 4: PRODUCTION BY CATEGORY (DOUGHNUT) ==========
    prodByCategoryChart = new Chart(document.getElementById('prodByCategoryChart'), {
        type: 'doughnut',
        data: { labels: [], datasets: [{ data: [], backgroundColor: [], borderColor: '#fff', borderWidth: 3, hoverOffset: 15 }] },
        options: buildDoughnutOptions(),
        plugins: [ChartDataLabels]
    });
});

// ========== UPDATE CHARTS ==========
function updateProductionCharts(data) {
    if (!data?.charts) return;
    console.log('📊 Updating production charts with:', data.charts);

    // CHART 1: By Factory — bar(result) + line(target) + titik%(achievement) + line(patokan 100%)
    if (data.charts.by_factory && prodByFactoryChart) {
        const factories  = Object.keys(data.charts.by_factory);
        const targets    = factories.map(f => data.charts.by_factory[f].target);
        const results    = factories.map(f => data.charts.by_factory[f].result);

        // Hitung % per factory
        const pctArr = targets.map((tgt, i) =>
            tgt > 0 ? parseFloat((results[i] / tgt * 100).toFixed(1)) : null
        );

        prodByFactoryChart.data.labels           = factories;
        prodByFactoryChart.data.datasets[0].data = results;
        prodByFactoryChart.data.datasets[1].data = targets;
        prodByFactoryChart.data.datasets[2].data = pctArr;
        prodByFactoryChart.data.datasets[3].data = factories.map(() => 100);
        prodByFactoryChart.update();
        console.log('✅ Factory chart updated');
    }

    // CHART 2: By Machine
    if (data.charts.by_machine && prodByMachineChart) {
        prodByMachineChart.data.labels              = Object.keys(data.charts.by_machine);
        prodByMachineChart.data.datasets[0].data    = Object.values(data.charts.by_machine);
        prodByMachineChart.update();
        console.log('✅ Machine chart updated');
    }

    // CHART 3: By Form
    if (data.charts.by_form && prodByFormChart) {
        const labels = Object.keys(data.charts.by_form);
        const values = Object.values(data.charts.by_form);
        prodByFormChart.data.labels                       = labels;
        prodByFormChart.data.datasets[0].data             = values;
        prodByFormChart.data.datasets[0].backgroundColor  = generateColors(labels.length);
        prodByFormChart.update();
        console.log('✅ Form chart updated');
    }

    // CHART 4: By Category
    if (data.charts.by_category && prodByCategoryChart) {
        const labels = Object.keys(data.charts.by_category);
        const values = Object.values(data.charts.by_category);
        prodByCategoryChart.data.labels                       = labels;
        prodByCategoryChart.data.datasets[0].data             = values;
        prodByCategoryChart.data.datasets[0].backgroundColor  = generateColors(labels.length);
        prodByCategoryChart.update();
        console.log('✅ Category chart updated');
    }
}
</script>
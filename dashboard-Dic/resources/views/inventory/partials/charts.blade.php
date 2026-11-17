{{-- resources/views/inventory/partials/charts.blade.php --}}

{{-- CHART 1: INVENTORY AMOUNT BY FORM --}}
<div class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-slate-800 dark:to-slate-700 p-6 rounded-2xl shadow-xl mb-8 border border-blue-200 dark:border-slate-600">
    <div class="flex items-center justify-between mb-5">
        <div class="flex items-center">
            <div class="bg-blue-500 p-3 rounded-xl mr-4 shadow-lg">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <div>
                <h3 class="text-xl font-bold text-gray-800 dark:text-white">Inventory Amount by Form</h3>
                <p class="text-sm text-gray-600 dark:text-gray-300" id="monthlyAmountPeriod">Monthly comparison by form category</p>
            </div>
        </div>
    </div>
    <div class="bg-white dark:bg-slate-800 p-4 rounded-xl shadow-inner" style="height: 450px;">
        <canvas id="invMonthlyAmountChart"></canvas>
    </div>
</div>

{{-- ✅ CHART NEW: INVENTORY QTY BY FORM --}}
<div class="bg-gradient-to-br from-emerald-50 to-emerald-100 dark:from-slate-800 dark:to-slate-700 p-6 rounded-2xl shadow-xl mb-8 border border-emerald-200 dark:border-slate-600">
    <div class="flex items-center justify-between mb-5">
        <div class="flex items-center">
            <div class="bg-emerald-500 p-3 rounded-xl mr-4 shadow-lg">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/>
                </svg>
            </div>
            <div>
                <h3 class="text-xl font-bold text-gray-800 dark:text-white">Inventory Qty by Form</h3>
                <p class="text-sm text-gray-600 dark:text-gray-300" id="monthlyQtyPeriod">Monthly qty comparison by form category</p>
            </div>
        </div>
    </div>
    <div class="bg-white dark:bg-slate-800 p-4 rounded-xl shadow-inner" style="height: 450px;">
        <canvas id="invMonthlyQtyChart"></canvas>
    </div>
</div>

{{-- CHART 2 & 3: FG BREAKDOWN SIDE BY SIDE --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">

    {{-- FG-SOLID BREAKDOWN --}}
    <div class="bg-gradient-to-br from-pink-50 to-pink-100 dark:from-slate-800 dark:to-slate-700 p-6 rounded-2xl shadow-xl border border-pink-200 dark:border-slate-600">
        <div class="flex items-center mb-5">
            <div class="bg-pink-500 p-3 rounded-xl mr-4 shadow-lg">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-bold text-gray-800 dark:text-white">Finish Good Solid</h3>
                <p class="text-sm text-gray-600 dark:text-gray-300">Breakdown by Category & Type</p>
            </div>
        </div>
        
        <div class="bg-white dark:bg-slate-900 p-4 rounded-xl mb-4 shadow-inner">
            <div class="grid grid-cols-4 gap-3">
                <div class="text-center">
                    <p class="text-xs text-gray-500 dark:text-gray-400">Cat A</p>
                    <h4 id="fgSolidCatA" class="text-xl font-bold text-blue-600 dark:text-blue-400">0</h4>
                </div>
                <div class="text-center">
                    <p class="text-xs text-gray-500 dark:text-gray-400">Cat B</p>
                    <h4 id="fgSolidCatB" class="text-xl font-bold text-green-600 dark:text-green-400">0</h4>
                </div>
                <div class="text-center">
                    <p class="text-xs text-gray-500 dark:text-gray-400">Cat C</p>
                    <h4 id="fgSolidCatC" class="text-xl font-bold text-orange-600 dark:text-orange-400">0</h4>
                </div>
                <div class="text-center">
                    <p class="text-xs text-gray-500 dark:text-gray-400">Cat X</p>
                    <h4 id="fgSolidCatX" class="text-xl font-bold text-gray-600 dark:text-gray-400">0</h4>
                </div>
            </div>
        </div>
        
        <div class="bg-white dark:bg-slate-800 p-4 rounded-xl shadow-inner" style="height: 350px;">
            <canvas id="invFgSolidChart"></canvas>
        </div>
    </div>

    {{-- FG-LIQUID BREAKDOWN --}}
    <div class="bg-gradient-to-br from-purple-50 to-purple-100 dark:from-slate-800 dark:to-slate-700 p-6 rounded-2xl shadow-xl border border-purple-200 dark:border-slate-600">
        <div class="flex items-center mb-5">
            <div class="bg-purple-500 p-3 rounded-xl mr-4 shadow-lg">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-bold text-gray-800 dark:text-white">Finish Good Liquid</h3>
                <p class="text-sm text-gray-600 dark:text-gray-300">Breakdown by Category & Type</p>
            </div>
        </div>
        
        <div class="bg-white dark:bg-slate-900 p-4 rounded-xl mb-4 shadow-inner">
            <div class="grid grid-cols-4 gap-3">
                <div class="text-center">
                    <p class="text-xs text-gray-500 dark:text-gray-400">Cat A</p>
                    <h4 id="fgLiquidCatA" class="text-xl font-bold text-blue-600 dark:text-blue-400">0</h4>
                </div>
                <div class="text-center">
                    <p class="text-xs text-gray-500 dark:text-gray-400">Cat B</p>
                    <h4 id="fgLiquidCatB" class="text-xl font-bold text-green-600 dark:text-green-400">0</h4>
                </div>
                <div class="text-center">
                    <p class="text-xs text-gray-500 dark:text-gray-400">Cat C</p>
                    <h4 id="fgLiquidCatC" class="text-xl font-bold text-orange-600 dark:text-orange-400">0</h4>
                </div>
                <div class="text-center">
                    <p class="text-xs text-gray-500 dark:text-gray-400">Cat X</p>
                    <h4 id="fgLiquidCatX" class="text-xl font-bold text-gray-600 dark:text-gray-400">0</h4>
                </div>
            </div>
        </div>
        
        <div class="bg-white dark:bg-slate-800 p-4 rounded-xl shadow-inner" style="height: 350px;">
            <canvas id="invFgLiquidChart"></canvas>
        </div>
    </div>

</div>

{{-- TABLE: INVENTORY FORECAST SCENARIO --}}
<div class="bg-gradient-to-br from-indigo-50 to-indigo-100 dark:from-slate-800 dark:to-slate-700 p-6 rounded-2xl shadow-xl border border-indigo-200 dark:border-slate-600">
    <div class="flex items-center mb-5">
        <div class="bg-indigo-500 p-3 rounded-xl mr-4 shadow-lg">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
            </svg>
        </div>
        <div>
            <h3 class="text-xl font-bold text-gray-800 dark:text-white">Slow Moving Scenario</h3>
            <p class="text-sm text-gray-600 dark:text-gray-300">Inventory Overview</p>
        </div>
    </div>
    
    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-inner overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-slate-700">
                <thead class="bg-indigo-100 dark:bg-slate-900">
                    <tr>
                        <th rowspan="2" class="px-4 py-3 text-left text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider border-r border-gray-300 dark:border-slate-700">Category</th>
                        <th colspan="4" class="px-4 py-2 text-center text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider border-r border-gray-300 dark:border-slate-700">Quantity (KG)</th>
                        <th colspan="4" class="px-4 py-2 text-center text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Amount (Idr)</th>
                    </tr>
                    <tr>
                        <th class="px-3 py-2 text-center text-xs font-semibold text-gray-600 dark:text-gray-400 uppercase">Expired</th>
                        <th class="px-3 py-2 text-center text-xs font-semibold text-gray-600 dark:text-gray-400 uppercase">Scenario A</th>
                        <th class="px-3 py-2 text-center text-xs font-semibold text-gray-600 dark:text-gray-400 uppercase">Scenario B</th>
                        <th class="px-3 py-2 text-center text-xs font-semibold text-gray-600 dark:text-gray-400 uppercase border-r border-gray-300 dark:border-slate-700">Scenario C</th>
                        <th class="px-3 py-2 text-center text-xs font-semibold text-gray-600 dark:text-gray-400 uppercase">Expired</th>
                        <th class="px-3 py-2 text-center text-xs font-semibold text-gray-600 dark:text-gray-400 uppercase">Scenario A</th>
                        <th class="px-3 py-2 text-center text-xs font-semibold text-gray-600 dark:text-gray-400 uppercase">Scenario B</th>
                        <th class="px-3 py-2 text-center text-xs font-semibold text-gray-600 dark:text-gray-400 uppercase">Scenario C</th>
                    </tr>
                </thead>
                <tbody id="inventoryTableBody" class="bg-white dark:bg-slate-800 divide-y divide-gray-200 dark:divide-slate-700">
                    <!-- Data will be populated by JavaScript -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>

<script>
// ========== HELPER FUNCTIONS ==========
if (typeof formatNumber === 'undefined') {
    window.formatNumber = function(num) {
        if (!num || num === 0) return '0';
        return num.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    };
}

if (typeof formatCurrency === 'undefined') {
    window.formatCurrency = function(num) {
        if (!num || num === 0) return '0';
        return Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    };
}

if (typeof formatMillions === 'undefined') {
    window.formatMillions = function(value) {
        if (value === 0) return '0';
        const millions = value / 1000000;
        if (millions >= 1000) return (millions / 1000).toFixed(1) + 'B';
        if (millions >= 1)    return millions.toFixed(0) + 'M';
        if (millions >= 0.1)  return millions.toFixed(1) + 'M';
        return (value / 1000).toFixed(0) + 'K';
    };
}

// ✅ Format qty axis (K / M singkat tanpa desimal kalau bisa)
if (typeof formatQtyAxis === 'undefined') {
    window.formatQtyAxis = function(value) {
        if (value === 0) return '0';
        if (value >= 1000000) return (value / 1000000).toFixed(1) + 'M';
        if (value >= 1000)    return (value / 1000).toFixed(0) + 'K';
        return value.toFixed(0);
    };
}

// ========== CENTER TEXT PLUGIN FOR DONUT CHARTS ==========
const centerTextPlugin = {
    id: 'centerText',
    beforeDraw: function(chart) {
        if (chart.config.options.plugins.centerText && chart.config.options.plugins.centerText.display) {
            const ctx = chart.ctx;
            const centerX = (chart.chartArea.left + chart.chartArea.right) / 2;
            const centerY = (chart.chartArea.top + chart.chartArea.bottom) / 2;
            
            ctx.save();
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            
            const totalValue = chart.config.options.plugins.centerText.text;
            ctx.font = 'bold 28px Arial';
            ctx.fillStyle = chart.config.options.plugins.centerText.color || '#1f2937';
            ctx.fillText(totalValue, centerX, centerY - 10);
            
            const label = chart.config.options.plugins.centerText.label || 'Total';
            ctx.font = '12px Arial';
            ctx.fillStyle = '#6b7280';
            ctx.fillText(label, centerX, centerY + 15);
            
            ctx.restore();
        }
    }
};

// ========== CHART VARIABLES ==========
let invMonthlyAmountChart, invMonthlyQtyChart, invFgSolidChart, invFgLiquidChart;

// ========== COLOR PALETTES ==========
const formColors = {
    'Raw Material': 'rgba(59, 130, 246, 0.8)',
    'FG - Solid':   'rgba(236, 72, 153, 0.8)',
    'FG - Liquid':  'rgba(139, 92, 246, 0.8)',
    'Base Solid':   'rgba(34, 197, 94, 0.8)',
    'Base Liquid':  'rgba(6, 182, 212, 0.8)',
    'Packaging':    'rgba(245, 158, 11, 0.8)',
    'Spareparts':   'rgba(107, 114, 128, 0.8)',
    'Solar':        'rgba(239, 68, 68, 0.8)',
    'Others':       'rgba(0, 0, 0, 0.8)'
};

// ========== SHARED STACKED BAR OPTIONS BUILDER ==========
function buildStackedBarOptions(yAxisLabel, yTickFormatter, tooltipValueFormatter) {
    return {
        responsive: true,
        maintainAspectRatio: false,
        interaction: { mode: 'nearest', intersect: true, axis: 'x' },
        plugins: {
            legend: {
                display: true,
                position: 'top',
                labels: {
                    font: { size: 11, weight: '600' },
                    padding: 10,
                    usePointStyle: true,
                    pointStyle: 'rect',
                    boxWidth: 12,
                    boxHeight: 12
                }
            },
            tooltip: {
                mode: 'nearest',
                intersect: true,
                axis: 'x',
                callbacks: {
                    title: (items) => items.length ? items[0].label : '',
                    afterTitle: (items) => {
                        if (!items.length) return '';
                        const stack = items[0].dataset.stack;
                        const year  = stack === 'prev' ? items[0].chart.data.datasets[0].label.split(' ')[0] : items[0].chart.data.datasets.find(d => d.stack === 'curr')?.label.split(' ')[0];
                        return '━━━━━━━━━━━━━━━━\nYear: ' + (stack === 'prev' ? (parseInt(new Date().getFullYear()) - 1) : new Date().getFullYear());
                    },
                    label: (context) => {
                        const value = context.parsed.y;
                        if (!value) return null;
                        return context.dataset.label + ': ' + tooltipValueFormatter(value);
                    },
                    footer: (items) => {
                        if (!items.length) return '';
                        const dataIndex = items[0].dataIndex;
                        const chart     = items[0].chart;
                        const stack     = items[0].dataset.stack;
                        let total = 0;
                        chart.data.datasets.forEach(ds => {
                            if (ds.stack === stack) total += ds.data[dataIndex] || 0;
                        });
                        return total ? '━━━━━━━━━━━━━━━━\nTotal: ' + tooltipValueFormatter(total) : '';
                    }
                }
            },
            datalabels: {
                display: (context) => {
                    const chart     = context.chart;
                    const stack     = context.dataset.stack;
                    const dsInStack = chart.data.datasets.filter(ds => ds.stack === stack);
                    return dsInStack[dsInStack.length - 1] === context.dataset;
                },
                color: '#1f2937',
                font: { weight: 'bold', size: 10 },
                formatter: (value, context) => {
                    const chart     = context.chart;
                    const dataIndex = context.dataIndex;
                    const stack     = context.dataset.stack;
                    let total = 0;
                    chart.data.datasets.forEach(ds => {
                        if (ds.stack === stack) total += ds.data[dataIndex] || 0;
                    });
                    return yTickFormatter(total);
                },
                anchor: 'end',
                align: 'top',
                offset: 4
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                stacked: true,
                ticks: { callback: (v) => yTickFormatter(v), font: { size: 10 } },
                title: { display: true, text: yAxisLabel, font: { size: 11, weight: 'bold' } }
            },
            x: { stacked: true, ticks: { font: { size: 11, weight: '600' } } }
        }
    };
}

document.addEventListener('DOMContentLoaded', function() {

    // ✅ CHART 1: Monthly Amount (Stacked Bar)
    const ctx1 = document.getElementById('invMonthlyAmountChart');
    if (ctx1) {
        invMonthlyAmountChart = new Chart(ctx1, {
            type: 'bar',
            data: { labels: [], datasets: [] },
            options: buildStackedBarOptions('Amount (IDR)', formatMillions, formatCurrency),
            plugins: [ChartDataLabels]
        });
    }

    // ✅ CHART NEW: Monthly Qty (Stacked Bar)
    const ctx1b = document.getElementById('invMonthlyQtyChart');
    if (ctx1b) {
        invMonthlyQtyChart = new Chart(ctx1b, {
            type: 'bar',
            data: { labels: [], datasets: [] },
            options: buildStackedBarOptions('Qty (KG / PCS / L)', formatQtyAxis, (v) => formatCurrency(v) + ' unit'),
            plugins: [ChartDataLabels]
        });
    }

    // Register center text plugin
    Chart.register(centerTextPlugin);

    // ✅ CHART 2: FG Solid (Doughnut)
    const ctx2 = document.getElementById('invFgSolidChart');
    if (ctx2) {
        invFgSolidChart = new Chart(ctx2, {
            type: 'doughnut',
            data: { labels: [], datasets: [{ data: [], backgroundColor: [], borderColor: '#fff', borderWidth: 2 }] },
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
                                return data.labels.map((label, i) => {
                                    const value = data.datasets[0].data[i];
                                    const total = data.datasets[0].data.reduce((a, b) => a + b, 0);
                                    const pct   = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                    return { text: `${label} (${pct}%)`, fillStyle: data.datasets[0].backgroundColor[i], hidden: false, index: i };
                                });
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: (context) => {
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const pct   = total > 0 ? ((context.parsed / total) * 100).toFixed(1) : 0;
                                return context.label + ': ' + formatCurrency(context.parsed) + ' (' + pct + '%)';
                            }
                        }
                    },
                    datalabels: { display: false },
                    centerText: { display: true, text: '0', label: 'Total Qty', color: '#ec4899' }
                },
                cutout: '65%'
            }
        });
    }

    // ✅ CHART 3: FG Liquid (Doughnut)
    const ctx3 = document.getElementById('invFgLiquidChart');
    if (ctx3) {
        invFgLiquidChart = new Chart(ctx3, {
            type: 'doughnut',
            data: { labels: [], datasets: [{ data: [], backgroundColor: [], borderColor: '#fff', borderWidth: 2 }] },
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
                                return data.labels.map((label, i) => {
                                    const value = data.datasets[0].data[i];
                                    const total = data.datasets[0].data.reduce((a, b) => a + b, 0);
                                    const pct   = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                    return { text: `${label} (${pct}%)`, fillStyle: data.datasets[0].backgroundColor[i], hidden: false, index: i };
                                });
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: (context) => {
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const pct   = total > 0 ? ((context.parsed / total) * 100).toFixed(1) : 0;
                                return context.label + ': ' + formatCurrency(context.parsed) + ' (' + pct + '%)';
                            }
                        }
                    },
                    datalabels: { display: false },
                    centerText: { display: true, text: '0', label: 'Total Qty', color: '#8b5cf6' }
                },
                cutout: '65%'
            }
        });
    }
});

// ========== COLOR GENERATOR ==========
function generateColors(count) {
    const colors = [
        'rgba(59,130,246,0.8)', 'rgba(34,197,94,0.8)', 'rgba(249,115,22,0.8)', 
        'rgba(139,92,246,0.8)', 'rgba(236,72,153,0.8)', 'rgba(245,158,11,0.8)', 
        'rgba(6,182,212,0.8)',  'rgba(16,185,129,0.8)', 'rgba(244,63,94,0.8)', 
        'rgba(99,102,241,0.8)', 'rgba(132,204,22,0.8)', 'rgba(234,179,8,0.8)', 
        'rgba(20,184,166,0.8)', 'rgba(168,85,247,0.8)', 'rgba(239,68,68,0.8)'
    ];
    if (count > colors.length) {
        for (let i = colors.length; i < count; i++) {
            colors.push(`hsla(${(i * 137.508) % 360}, 70%, 60%, 0.8)`);
        }
    }
    return colors.slice(0, count);
}

// ========== HELPER: Build stacked bar datasets from monthly data ==========
function buildStackedDatasets(ma, valueKey) {
    const datasets = [];

    // Previous Year
    ma.forms.forEach(form => {
        const prevData = (ma.previous_year[form] || Array(12).fill(0));
        datasets.push({
            label: `${ma.year_prev} - ${form}`,
            data: prevData,
            backgroundColor: formColors[form] || 'rgba(156, 163, 175, 0.8)',
            borderColor: 'rgba(255, 255, 255, 0.5)',
            borderWidth: 1,
            stack: 'prev',
            barPercentage: 0.9,
            categoryPercentage: 0.8
        });
    });

    // Current Year
    ma.forms.forEach(form => {
        const currData = (ma.current_year[form] || Array(12).fill(0));
        datasets.push({
            label: `${ma.year_curr} - ${form}`,
            data: currData,
            backgroundColor: formColors[form] || 'rgba(156, 163, 175, 0.8)',
            borderColor: 'rgba(255, 255, 255, 0.5)',
            borderWidth: 1,
            stack: 'curr',
            barPercentage: 0.9,
            categoryPercentage: 0.8
        });
    });

    return datasets;
}

// ========== UPDATE CHARTS FUNCTION ==========
window.updateInventoryCharts = function(data) {
    if (!data?.charts) {
        console.warn('⚠️ No chart data received');
        return;
    }

    console.log('📊 Updating inventory charts with:', data.charts);

    // ✅ CHART 1: Monthly Amount
    if (data.charts.monthly_amount && invMonthlyAmountChart) {
        const ma = data.charts.monthly_amount;
        if (ma.labels && ma.forms) {
            invMonthlyAmountChart.data.labels   = ma.labels;
            invMonthlyAmountChart.data.datasets = buildStackedDatasets(ma);

            const periodEl = document.getElementById('monthlyAmountPeriod');
            if (periodEl) periodEl.innerText = `Comparison ${ma.year_prev} vs ${ma.year_curr} by Form Category`;

            invMonthlyAmountChart.update('none');
            console.log('✅ Monthly Amount chart updated');
        }
    }

    // ✅ CHART NEW: Monthly Qty
    if (data.charts.monthly_qty && invMonthlyQtyChart) {
        const mq = data.charts.monthly_qty;
        if (mq.labels && mq.forms) {
            invMonthlyQtyChart.data.labels   = mq.labels;
            invMonthlyQtyChart.data.datasets = buildStackedDatasets(mq);

            const periodEl = document.getElementById('monthlyQtyPeriod');
            if (periodEl) periodEl.innerText = `Qty Comparison ${mq.year_prev} vs ${mq.year_curr} by Form Category`;

            invMonthlyQtyChart.update('none');
            console.log('✅ Monthly Qty chart updated');
        }
    }

    // ✅ CHART 2: FG Solid
    if (data.charts.fg_solid && invFgSolidChart) {
        document.getElementById('fgSolidCatA').innerText = formatCurrency(data.charts.fg_solid.cat_summary?.A || 0);
        document.getElementById('fgSolidCatB').innerText = formatCurrency(data.charts.fg_solid.cat_summary?.B || 0);
        document.getElementById('fgSolidCatC').innerText = formatCurrency(data.charts.fg_solid.cat_summary?.C || 0);
        document.getElementById('fgSolidCatX').innerText = formatCurrency(data.charts.fg_solid.cat_summary?.X || 0);

        const fgSolidTotal = Object.values(data.charts.fg_solid.cat_summary || {}).reduce((a, b) => a + b, 0);
        const labels = Object.keys(data.charts.fg_solid.breakdown || {});
        const values = Object.values(data.charts.fg_solid.breakdown || {});

        if (labels.length > 0) {
            invFgSolidChart.data.labels = labels;
            invFgSolidChart.data.datasets[0].data = values;
            invFgSolidChart.data.datasets[0].backgroundColor = generateColors(labels.length);
            invFgSolidChart.options.plugins.centerText.text = formatCurrency(fgSolidTotal);
            invFgSolidChart.update('none');
        }
    }

    // ✅ CHART 3: FG Liquid
    if (data.charts.fg_liquid && invFgLiquidChart) {
        document.getElementById('fgLiquidCatA').innerText = formatCurrency(data.charts.fg_liquid.cat_summary?.A || 0);
        document.getElementById('fgLiquidCatB').innerText = formatCurrency(data.charts.fg_liquid.cat_summary?.B || 0);
        document.getElementById('fgLiquidCatC').innerText = formatCurrency(data.charts.fg_liquid.cat_summary?.C || 0);
        document.getElementById('fgLiquidCatX').innerText = formatCurrency(data.charts.fg_liquid.cat_summary?.X || 0);

        const fgLiquidTotal = Object.values(data.charts.fg_liquid.cat_summary || {}).reduce((a, b) => a + b, 0);
        const labels = Object.keys(data.charts.fg_liquid.breakdown || {});
        const values = Object.values(data.charts.fg_liquid.breakdown || {});

        if (labels.length > 0) {
            invFgLiquidChart.data.labels = labels;
            invFgLiquidChart.data.datasets[0].data = values;
            invFgLiquidChart.data.datasets[0].backgroundColor = generateColors(labels.length);
            invFgLiquidChart.options.plugins.centerText.text = formatCurrency(fgLiquidTotal);
            invFgLiquidChart.update('none');
        }
    }

    // ✅ TABLE: Inventory Forecast Scenario
    if (data.charts.forecast_table) {
        updateForecastTable(data.charts.forecast_table);
    }
};

// ========== UPDATE TABLE FUNCTION ==========
function updateForecastTable(tableData) {
    const tbody = document.getElementById('inventoryTableBody');
    if (!tbody) return;

    tbody.innerHTML = '';

    const categories = ['Raw Material', 'FG - Solid', 'Base Solid', 'FG - Liquid', 'Base Liquid'];
    let totals = { qty_expired: 0, qty_a: 0, qty_b: 0, qty_c: 0, amt_expired: 0, amt_a: 0, amt_b: 0, amt_c: 0 };

    categories.forEach(category => {
        const rowData = tableData[category] || { qty_expired: 0, qty_a: 0, qty_b: 0, qty_c: 0, amt_expired: 0, amt_a: 0, amt_b: 0, amt_c: 0 };
        Object.keys(totals).forEach(k => { totals[k] += rowData[k]; });

        const tr = document.createElement('tr');
        tr.className = 'hover:bg-gray-50 dark:hover:bg-slate-700 transition';
        tr.innerHTML = `
            <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-white border-r border-gray-200 dark:border-slate-700">${category}</td>
            <td class="px-3 py-3 text-sm text-right text-gray-700 dark:text-gray-300">${formatCurrency(rowData.qty_expired)}</td>
            <td class="px-3 py-3 text-sm text-right text-gray-700 dark:text-gray-300">${formatCurrency(rowData.qty_a)}</td>
            <td class="px-3 py-3 text-sm text-right text-gray-700 dark:text-gray-300">${formatCurrency(rowData.qty_b)}</td>
            <td class="px-3 py-3 text-sm text-right text-gray-700 dark:text-gray-300 border-r border-gray-200 dark:border-slate-700">${formatCurrency(rowData.qty_c)}</td>
            <td class="px-3 py-3 text-sm text-right text-gray-700 dark:text-gray-300">${formatCurrency(rowData.amt_expired)}</td>
            <td class="px-3 py-3 text-sm text-right text-gray-700 dark:text-gray-300">${formatCurrency(rowData.amt_a)}</td>
            <td class="px-3 py-3 text-sm text-right text-gray-700 dark:text-gray-300">${formatCurrency(rowData.amt_b)}</td>
            <td class="px-3 py-3 text-sm text-right text-gray-700 dark:text-gray-300">${formatCurrency(rowData.amt_c)}</td>
        `;
        tbody.appendChild(tr);
    });

    const totalTr = document.createElement('tr');
    totalTr.className = 'bg-indigo-100 dark:bg-indigo-900 font-bold border-t-2 border-indigo-300 dark:border-indigo-600';
    totalTr.innerHTML = `
        <td class="px-4 py-3 text-sm font-bold text-gray-900 dark:text-white border-r border-gray-300 dark:border-slate-600">TOTAL</td>
        <td class="px-3 py-3 text-sm text-right font-bold text-gray-900 dark:text-white">${formatCurrency(totals.qty_expired)}</td>
        <td class="px-3 py-3 text-sm text-right font-bold text-gray-900 dark:text-white">${formatCurrency(totals.qty_a)}</td>
        <td class="px-3 py-3 text-sm text-right font-bold text-gray-900 dark:text-white">${formatCurrency(totals.qty_b)}</td>
        <td class="px-3 py-3 text-sm text-right font-bold text-gray-900 dark:text-white border-r border-gray-300 dark:border-slate-600">${formatCurrency(totals.qty_c)}</td>
        <td class="px-3 py-3 text-sm text-right font-bold text-gray-900 dark:text-white">${formatCurrency(totals.amt_expired)}</td>
        <td class="px-3 py-3 text-sm text-right font-bold text-gray-900 dark:text-white">${formatCurrency(totals.amt_a)}</td>
        <td class="px-3 py-3 text-sm text-right font-bold text-gray-900 dark:text-white">${formatCurrency(totals.amt_b)}</td>
        <td class="px-3 py-3 text-sm text-right font-bold text-gray-900 dark:text-white">${formatCurrency(totals.amt_c)}</td>
    `;
    tbody.appendChild(totalTr);

    console.log('✅ Forecast table updated with totals');
}
</script>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

    {{-- CHART 1: Expense by Department --}}
    <div class="bg-white dark:bg-slate-800 p-5 rounded-xl shadow-lg">
        <h3 class="text-lg font-semibold mb-4 text-gray-700 dark:text-gray-200">Expense by Department</h3>
        <div style="position: relative; height: 350px;">
            <canvas id="expByDeptChart"></canvas>
        </div>
    </div>

    {{-- CHART 2: Expense Trend --}}
    <div class="bg-white dark:bg-slate-800 p-5 rounded-xl shadow-lg">
        <h3 class="text-lg font-semibold mb-4 text-gray-700 dark:text-gray-200">Expense Trend</h3>
        <div style="position: relative; height: 350px;">
            <canvas id="expTrendChart"></canvas>
        </div>
    </div>

</div>

{{-- CHART 3: Top 10 Cost Elements --}}
<div class="bg-white dark:bg-slate-800 p-5 rounded-xl shadow-lg mb-6">
    <h3 class="text-lg font-semibold mb-4 text-gray-700 dark:text-gray-200">Top 10 Cost Elements</h3>
    <div style="position: relative; height: 300px;">
        <canvas id="topCostElementsChart"></canvas>
    </div>
</div>

<script>
/* Expense by Department */
let expByDeptChart = new Chart(document.getElementById('expByDeptChart'), {
    type: 'doughnut',
    data: {
        labels: [],
        datasets: [{
            data: [],
            backgroundColor: [
                '#ef4444', '#f97316', '#f59e0b', '#eab308',
                '#84cc16', '#22c55e', '#10b981', '#14b8a6',
                '#06b6d4', '#0ea5e9', '#3b82f6', '#6366f1'
            ]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { position: 'right' },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return context.label + ': Rp ' + formatNumber(context.parsed);
                    }
                }
            }
        }
    }
});

/* Expense Trend */
let expTrendChart = new Chart(document.getElementById('expTrendChart'), {
    type: 'line',
    data: {
        labels: [],
        datasets: [{
            label: 'Expense',
            data: [],
            borderColor: '#ef4444',
            backgroundColor: 'rgba(239, 68, 68, 0.1)',
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return 'Rp ' + (value / 1000000).toFixed(0) + 'M';
                    }
                }
            }
        }
    }
});

/* Top Cost Elements */
let topCostElementsChart = new Chart(document.getElementById('topCostElementsChart'), {
    type: 'bar',
    data: {
        labels: [],
        datasets: [{
            label: 'Cost',
            data: [],
            backgroundColor: '#ef4444'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        indexAxis: 'y',
        plugins: { legend: { display: false } },
        scales: {
            x: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return 'Rp ' + (value / 1000000).toFixed(1) + 'M';
                    }
                }
            }
        }
    }
});

function updateExpenseCharts(data) {
    if (!data || !data.charts) return;
    
    // By Department
    if (data.charts.by_department) {
        expByDeptChart.data.labels = Object.keys(data.charts.by_department);
        expByDeptChart.data.datasets[0].data = Object.values(data.charts.by_department);
        expByDeptChart.update();
    }
    
    // Trend
    if (data.charts.trend) {
        expTrendChart.data.labels = Object.keys(data.charts.trend);
        expTrendChart.data.datasets[0].data = Object.values(data.charts.trend);
        expTrendChart.update();
    }
    
    // Top Cost Elements
    if (data.charts.top_elements) {
        topCostElementsChart.data.labels = Object.keys(data.charts.top_elements);
        topCostElementsChart.data.datasets[0].data = Object.values(data.charts.top_elements);
        topCostElementsChart.update();
    }
}
</script>
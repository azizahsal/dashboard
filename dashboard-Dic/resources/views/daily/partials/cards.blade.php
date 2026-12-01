{{-- resources/views/daily/partials/cards.blade.php --}}

<div class="grid grid-cols-1 md:grid-cols-4 gap-4">

    {{-- CARD 1: TOTAL PRODUCTION --}}
    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg shadow-lg p-4 text-white hover:shadow-xl transition">
        <div class="flex items-center justify-between mb-2">
            <p class="text-blue-100 text-xs font-medium">Total Production</p>
            <svg class="w-8 h-8 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
            </svg>
        </div>
        <h2 id="dailyCardTotalProd" class="text-3xl font-bold mb-1">0</h2>
        <div class="text-xs text-blue-100">Total this period</div>
    </div>

    {{-- CARD 2: TOTAL SALES --}}
    <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-lg shadow-lg p-4 text-white hover:shadow-xl transition">
        <div class="flex items-center justify-between mb-2">
            <p class="text-green-100 text-xs font-medium">Total Sales</p>
            <svg class="w-8 h-8 text-green-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
            </svg>
        </div>
        <h2 id="dailyCardTotalSales" class="text-3xl font-bold mb-1">0</h2>
        <div class="text-xs text-green-100">Total this period</div>
    </div>

    {{-- CARD 3: AVG PRODUCTION --}}
    <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg shadow-lg p-4 text-white hover:shadow-xl transition">
        <div class="flex items-center justify-between mb-2">
            <p class="text-purple-100 text-xs font-medium">Avg Production</p>
            <svg class="w-8 h-8 text-purple-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
        </div>
        <h2 id="dailyCardAvgProd" class="text-3xl font-bold mb-1">0</h2>
        <div class="text-xs text-purple-100">Per day</div>
    </div>

    {{-- CARD 4: AVG SALES --}}
    <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-lg shadow-lg p-4 text-white hover:shadow-xl transition">
        <div class="flex items-center justify-between mb-2">
            <p class="text-orange-100 text-xs font-medium">Avg Sales</p>
            <svg class="w-8 h-8 text-orange-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
        </div>
        <h2 id="dailyCardAvgSales" class="text-3xl font-bold mb-1">0</h2>
        <div class="text-xs text-orange-100">Per day</div>
    </div>

</div>

<script>

if (typeof formatCurrency === 'undefined') {
    window.formatCurrency = function(num) {
        if (!num || num === 0) return '0';
        return Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    };
}    
function updateDailyCards(data) {
    if (!data || !data.cards) return;
    
    document.getElementById('dailyCardTotalProd').innerText = formatCurrency(data.cards.total_production);
    document.getElementById('dailyCardTotalSales').innerText = formatCurrency(data.cards.total_sales);
    document.getElementById('dailyCardAvgProd').innerText = formatCurrency(data.cards.avg_production);
    document.getElementById('dailyCardAvgSales').innerText = formatCurrency(data.cards.avg_sales);
}
</script>
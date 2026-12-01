{{-- resources/views/dashboard/partials/cards.blade.php --}}
{{-- SWAPPED: Now shows Budget, On Hand, Sales, Remain Order cards (from sales) --}}

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">

    {{-- CARD 1: BUDGET --}}
    <div class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900 dark:to-blue-800 rounded-xl shadow-lg p-6 hover:shadow-2xl transition border-2 border-blue-200 dark:border-blue-700">
        <div class="flex items-center justify-between mb-4">
            <p class="text-blue-800 dark:text-blue-100 text-xl font-semibold">Budget <span class="text-xs text-blue-600 dark:text-blue-300"></span></p>
            <div class="bg-blue-500 p-3 rounded-xl shadow-lg">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
        </div>

        <div class="space-y-3 mb-4">
            <div class="flex justify-between items-center">
                <span class="text-xs text-blue-700 dark:text-blue-300 w-16 font-medium">Qty:</span>
                <h2 id="dashCardBudgetQty" class="text-xl font-bold text-blue-700 dark:text-blue-200 text-right flex-1 font-mono">0</h2>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-xs text-blue-600 dark:text-blue-400 w-16 font-medium">Amount:</span>
                <span id="dashCardBudgetAmt" class="text-xl font-bold text-blue-600 dark:text-blue-300 text-right flex-1 font-mono">0</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-xs text-blue-600 dark:text-blue-400 w-16 font-medium">GM:</span>
                <span id="dashCardBudgetGM" class="text-xl font-bold text-blue-600 dark:text-blue-300 text-right flex-1 font-mono">0</span>
            </div>
        </div>

        <div class="flex justify-between items-center pt-2 border-t border-blue-200 dark:border-blue-700 text-xs">
            <span class="text-blue-700 dark:text-blue-300 font-medium">GM %</span>
            <span id="dashCardBudgetGMPercent" class="font-bold text-blue-700 dark:text-blue-200 font-mono text-sm">0%</span>
        </div>
    </div>

    {{-- CARD 2: ON HAND --}}
    <div class="bg-gradient-to-br from-emerald-50 to-emerald-100 dark:from-emerald-900 dark:to-emerald-800 rounded-xl shadow-lg p-6 hover:shadow-2xl transition border-2 border-emerald-200 dark:border-emerald-700">
        <div class="flex items-center justify-between mb-4">
            <p class="text-emerald-800 dark:text-emerald-100 text-xl font-semibold">On Hand <span class="text-xs text-emerald-600 dark:text-emerald-300"></span></p>
            <div class="bg-emerald-500 p-3 rounded-xl shadow-lg">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
            </div>
        </div>

        <div class="space-y-3 mb-4">
            <div class="flex justify-between items-center">
                <span class="text-xs text-emerald-700 dark:text-emerald-300 w-16 font-medium">Qty:</span>
                <h2 id="dashCardOnHandQty" class="text-xl font-bold text-emerald-700 dark:text-emerald-200 text-right flex-1 font-mono">0</h2>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-xs text-emerald-600 dark:text-emerald-400 w-16 font-medium">Amount:</span>
                <span id="dashCardOnHandAmt" class="text-xl font-bold text-emerald-600 dark:text-emerald-300 text-right flex-1 font-mono">0</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-xs text-emerald-600 dark:text-emerald-400 w-16 font-medium">GM:</span>
                <span id="dashCardOnHandGM" class="text-xl font-bold text-emerald-600 dark:text-emerald-300 text-right flex-1 font-mono">0</span>
            </div>
        </div>

        <div class="flex justify-between items-center pt-2 border-t border-emerald-200 dark:border-emerald-700 text-xs">
            <span class="text-emerald-700 dark:text-emerald-300 font-medium">GM %</span>
            <span id="dashCardOnHandGMPercent" class="font-bold text-emerald-700 dark:text-emerald-200 font-mono text-sm">0%</span>
        </div>
    </div>

    {{-- CARD 3: SALES --}}
    <div class="bg-gradient-to-br from-purple-50 to-purple-100 dark:from-purple-900 dark:to-purple-800 rounded-xl shadow-lg p-6 hover:shadow-2xl transition border-2 border-purple-200 dark:border-purple-700">
        <div class="flex items-center justify-between mb-4">
            <p class="text-purple-800 dark:text-purple-100 text-xl font-semibold">Sales <span class="text-xs text-purple-600 dark:text-purple-300"></span></p>
            <div class="bg-purple-500 p-3 rounded-xl shadow-lg">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                </svg>
            </div>
        </div>
        <div class="space-y-3 mb-4">
            <div class="flex justify-between items-center">
                <span class="text-xs text-purple-700 dark:text-purple-300 w-16 font-medium">Qty:</span>
                <h2 id="dashCardSalesQty" class="text-xl font-bold text-purple-700 dark:text-purple-200 text-right flex-1 font-mono">0</h2>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-xs text-purple-600 dark:text-purple-400 w-16 font-medium">Amount:</span>
                <span id="dashCardSalesAmt" class="text-xl font-bold text-purple-600 dark:text-purple-300 text-right flex-1 font-mono">0</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-xs text-purple-600 dark:text-purple-400 w-16 font-medium">GM:</span>
                <span id="dashCardSalesGM" class="text-xl font-bold text-purple-600 dark:text-purple-300 text-right flex-1 font-mono">0</span>
            </div>
        </div>
        <div class="flex justify-between items-center pt-2 border-t border-purple-200 dark:border-purple-700 text-xs">
            <span class="text-purple-700 dark:text-purple-300 font-medium">GM %</span>
            <span id="dashCardSalesGMPercent" class="font-bold text-purple-700 dark:text-purple-200 font-mono text-sm">0%</span>
        </div>
    </div>

    {{-- CARD 4: REMAIN ORDER --}}
    <div class="bg-gradient-to-br from-orange-50 to-orange-100 dark:from-orange-900 dark:to-orange-800 rounded-xl shadow-lg p-6 hover:shadow-2xl transition border-2 border-orange-200 dark:border-orange-700">
        <div class="flex items-center justify-between mb-4">
            <p class="text-orange-800 dark:text-orange-100 text-xl font-semibold">Remain Order <span class="text-xs text-orange-600 dark:text-orange-300"></span></p>
            <div class="bg-orange-500 p-3 rounded-xl shadow-lg">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
        </div>

        <div class="space-y-3 mb-4">
            <div class="flex justify-between items-center">
                <span class="text-xs text-orange-700 dark:text-orange-300 w-16 font-medium">Qty:</span>
                <h2 id="dashCardRemainQty" class="text-xl font-bold text-orange-700 dark:text-orange-200 text-right flex-1 font-mono">0</h2>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-xs text-orange-600 dark:text-orange-400 w-16 font-medium">Amount:</span>
                <span id="dashCardRemainAmt" class="text-xl font-bold text-orange-600 dark:text-orange-300 text-right flex-1 font-mono">0</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-xs text-orange-600 dark:text-orange-400 w-16 font-medium">GM:</span>
                <span id="dashCardRemainGM" class="text-xl font-bold text-orange-600 dark:text-orange-300 text-right flex-1 font-mono">0</span>
            </div>
        </div>

        <div class="flex justify-between items-center pt-2 border-t border-orange-200 dark:border-orange-700 text-xs">
            <span class="text-orange-700 dark:text-orange-300 font-medium">GM %</span>
            <span id="dashCardRemainGMPercent" class="font-bold text-orange-700 dark:text-orange-200 font-mono text-sm">0%</span>
        </div>
    </div>

</div>

<script>
// ========== HELPER FUNCTIONS ==========
window.formatNumber = function(num) {
    if (num === null || num === undefined || isNaN(num)) return '0';
    return Math.trunc(Number(num)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
};

window.formatCurrency = function(num) {
    if (num === null || num === undefined) return '0';
    return Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
};

window.formatPercent = function(num) {
    if (num === null || num === undefined) return '0%';
    return parseFloat(num).toFixed(1) + '%';
};

// ========== UPDATE DASHBOARD CARDS ==========
// Data source: DashboardController@getDashboardData
// Expected: data.cards.quantity, data.cards.amount, data.cards.gross_margin
window.updateDashboardCards = function(data) {
    if (!data || !data.cards) {
        console.error('❌ No card data received');
        return;
    }

    console.log('✅ Updating dashboard cards with:', data.cards);

    // ========== CARD 1: BUDGET ==========
    const budgetQty    = data.cards.quantity.budget   || 0;
    const budgetAmt    = data.cards.amount.budget     || 0;
    const budgetGM     = data.cards.gross_margin.budget || 0;
    const budgetGMPct  = budgetAmt > 0 ? ((budgetGM / budgetAmt) * 100).toFixed(1) : 0;

    document.getElementById('dashCardBudgetQty').innerText       = formatCurrency(budgetQty);
    document.getElementById('dashCardBudgetAmt').innerText       = formatCurrency(budgetAmt);
    document.getElementById('dashCardBudgetGM').innerText        = formatCurrency(budgetGM);
    document.getElementById('dashCardBudgetGMPercent').innerText = budgetGMPct + '%';

    // ========== CARD 2: ON HAND (Sales + Remain) ==========
    const salesQty = data.cards.quantity.sales     || 0;
    const salesAmt = data.cards.amount.sales       || 0;
    const salesGM  = data.cards.gross_margin.sales || 0;

    let remainQty = 0, remainAmt = 0, remainGM = 0;
    if (data.remain_details && data.remain_details.length > 0) {
        data.remain_details.forEach(item => {
            remainQty += parseFloat(item.RemainQty    || 0);
            remainAmt += parseFloat(item.RemainAmount || 0);
            remainGM  += parseFloat(item.RemainGM     || 0);
        });
    }

    const onHandQty   = salesQty + remainQty;
    const onHandAmt   = salesAmt + remainAmt;
    const onHandGM    = salesGM  + remainGM;
    const onHandGMPct = onHandAmt > 0 ? ((onHandGM / onHandAmt) * 100).toFixed(1) : 0;

    document.getElementById('dashCardOnHandQty').innerText       = formatCurrency(onHandQty);
    document.getElementById('dashCardOnHandAmt').innerText       = formatCurrency(onHandAmt);
    document.getElementById('dashCardOnHandGM').innerText        = formatCurrency(onHandGM);
    document.getElementById('dashCardOnHandGMPercent').innerText = onHandGMPct + '%';

    // ========== CARD 3: SALES ==========
    const salesGMPct = salesAmt > 0 ? ((salesGM / salesAmt) * 100).toFixed(1) : 0;

    document.getElementById('dashCardSalesQty').innerText       = formatCurrency(salesQty);
    document.getElementById('dashCardSalesAmt').innerText       = formatCurrency(salesAmt);
    document.getElementById('dashCardSalesGM').innerText        = formatCurrency(salesGM);
    document.getElementById('dashCardSalesGMPercent').innerText = salesGMPct + '%';

    // ========== CARD 4: REMAIN ORDER ==========
    const remainGMPct = remainAmt > 0 ? ((remainGM / remainAmt) * 100).toFixed(1) : 0;

    document.getElementById('dashCardRemainQty').innerText       = formatCurrency(remainQty);
    document.getElementById('dashCardRemainAmt').innerText       = formatCurrency(remainAmt);
    document.getElementById('dashCardRemainGM').innerText        = formatCurrency(remainGM);
    document.getElementById('dashCardRemainGMPercent').innerText = remainGMPct + '%';

    console.log('✅ Dashboard cards updated successfully');
};

// ========== INITIAL LOAD ==========
@if(isset($dashboardData))
document.addEventListener('DOMContentLoaded', function() {
    console.log('📊 Initial dashboard data:', @json($dashboardData));
    updateDashboardCards(@json($dashboardData));
});
@endif
</script>
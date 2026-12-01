{{-- resources/views/sales/partials/cards.blade.php --}}
{{-- Struktur PERSIS SAMA dengan dashboard/partials/cards.blade.php --}}
{{-- Cards: Quantity (TON), Amount (IDR), Gross Margin (IDR), Gross Margin (%) --}}

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">

    {{-- CARD 1: QUANTITY --}}
    <div class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900 dark:to-blue-800 rounded-xl shadow-lg p-6 hover:shadow-2xl transition border-2 border-blue-200 dark:border-blue-700">
        <div class="flex items-center justify-between mb-4">
            <p class="text-blue-800 dark:text-blue-100 text-xl font-semibold">Quantity <span class="text-xs text-blue-600 dark:text-blue-300">(TON)</span></p>
            <div class="bg-blue-500 p-3 rounded-xl shadow-lg">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
            </div>
        </div>

        <div class="space-y-3 mb-4">
            <div class="flex justify-between items-center">
                <span class="text-xs text-blue-700 dark:text-blue-300 w-16 font-medium">Sales:</span>
                <h2 id="salesCardQty" class="text-xl font-bold text-blue-700 dark:text-blue-200 text-right flex-1 font-mono">0</h2>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-xs text-blue-600 dark:text-blue-400 w-16 font-medium">Budget:</span>
                <span id="salesCardBudgetQty" class="text-xl font-bold text-blue-600 dark:text-blue-300 text-right flex-1 font-mono">0</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-xs text-blue-600 dark:text-blue-400 w-16 font-medium">Ach%:</span>
                <span id="salesCardQtyAch" class="text-xl font-bold text-blue-600 dark:text-blue-300 text-right flex-1 font-mono">0%</span>
            </div>
        </div>

        <div class="flex justify-between items-center pt-2 border-t border-blue-200 dark:border-blue-700 text-xs">
            <span class="text-blue-700 dark:text-blue-300 font-medium">vs Budget</span>
            <span id="salesCardQtyVsBudget" class="font-bold text-blue-700 dark:text-blue-200 font-mono text-sm">0%</span>
        </div>
    </div>

    {{-- CARD 2: AMOUNT --}}
    <div class="bg-gradient-to-br from-emerald-50 to-emerald-100 dark:from-emerald-900 dark:to-emerald-800 rounded-xl shadow-lg p-6 hover:shadow-2xl transition border-2 border-emerald-200 dark:border-emerald-700">
        <div class="flex items-center justify-between mb-4">
            <p class="text-emerald-800 dark:text-emerald-100 text-xl font-semibold">Amount <span class="text-xs text-emerald-600 dark:text-emerald-300">(IDR)</span></p>
            <div class="bg-emerald-500 p-3 rounded-xl shadow-lg">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>

        <div class="space-y-3 mb-4">
            <div class="flex justify-between items-center">
                <span class="text-xs text-emerald-700 dark:text-emerald-300 w-16 font-medium">Sales:</span>
                <h2 id="salesCardAmount" class="text-xl font-bold text-emerald-700 dark:text-emerald-200 text-right flex-1 font-mono">0</h2>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-xs text-emerald-600 dark:text-emerald-400 w-16 font-medium">Budget:</span>
                <span id="salesCardBudgetAmount" class="text-xl font-bold text-emerald-600 dark:text-emerald-300 text-right flex-1 font-mono">0</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-xs text-emerald-600 dark:text-emerald-400 w-16 font-medium">Ach%:</span>
                <span id="salesCardAmountAch" class="text-xl font-bold text-emerald-600 dark:text-emerald-300 text-right flex-1 font-mono">0%</span>
            </div>
        </div>

        <div class="flex justify-between items-center pt-2 border-t border-emerald-200 dark:border-emerald-700 text-xs">
            <span class="text-emerald-700 dark:text-emerald-300 font-medium">vs Budget</span>
            <span id="salesCardAmountVsBudget" class="font-bold text-emerald-700 dark:text-emerald-200 font-mono text-sm">0%</span>
        </div>
    </div>

    {{-- CARD 3: GROSS MARGIN (IDR) --}}
    <div class="bg-gradient-to-br from-purple-50 to-purple-100 dark:from-purple-900 dark:to-purple-800 rounded-xl shadow-lg p-6 hover:shadow-2xl transition border-2 border-purple-200 dark:border-purple-700">
        <div class="flex items-center justify-between mb-4">
            <p class="text-purple-800 dark:text-purple-100 text-xl font-semibold">Gross Margin <span class="text-xs text-purple-600 dark:text-purple-300">(IDR)</span></p>
            <div class="bg-purple-500 p-3 rounded-xl shadow-lg">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                </svg>
            </div>
        </div>

        <div class="space-y-3 mb-4">
            <div class="flex justify-between items-center">
                <span class="text-xs text-purple-700 dark:text-purple-300 w-16 font-medium">Sales:</span>
                <h2 id="salesCardGM" class="text-xl font-bold text-purple-700 dark:text-purple-200 text-right flex-1 font-mono">0</h2>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-xs text-purple-600 dark:text-purple-400 w-16 font-medium">Budget:</span>
                <span id="salesCardBudgetGM" class="text-xl font-bold text-purple-600 dark:text-purple-300 text-right flex-1 font-mono">0</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-xs text-purple-600 dark:text-purple-400 w-16 font-medium">Ach%:</span>
                <span id="salesCardGMAch" class="text-xl font-bold text-purple-600 dark:text-purple-300 text-right flex-1 font-mono">0%</span>
            </div>
        </div>

        <div class="flex justify-between items-center pt-2 border-t border-purple-200 dark:border-purple-700 text-xs">
            <span class="text-purple-700 dark:text-purple-300 font-medium">vs Budget</span>
            <span id="salesCardGMVsBudget" class="font-bold text-purple-700 dark:text-purple-200 font-mono text-sm">0%</span>
        </div>
    </div>

    {{-- CARD 4: GROSS MARGIN (%) --}}
    <div class="bg-gradient-to-br from-orange-50 to-orange-100 dark:from-orange-900 dark:to-orange-800 rounded-xl shadow-lg p-6 hover:shadow-2xl transition border-2 border-orange-200 dark:border-orange-700">
        <div class="flex items-center justify-between mb-4">
            <p class="text-orange-800 dark:text-orange-100 text-xl font-semibold">Gross Margin <span class="text-xs text-orange-600 dark:text-orange-300">(%)</span></p>
            <div class="bg-orange-500 p-3 rounded-xl shadow-lg">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
        </div>

        <div class="space-y-3 mb-4">
            <div class="flex justify-between items-center">
                <span class="text-xs text-orange-700 dark:text-orange-300 w-16 font-medium">Actual:</span>
                <h2 id="salesCardGMPercent" class="text-xl font-bold text-orange-700 dark:text-orange-200 text-right flex-1 font-mono">0%</h2>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-xs text-orange-600 dark:text-orange-400 w-16 font-medium">Budget:</span>
                <span id="salesCardBudgetGMPercent" class="text-xl font-bold text-orange-600 dark:text-orange-300 text-right flex-1 font-mono">0%</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-xs text-orange-600 dark:text-orange-400 w-16 font-medium">Diff:</span>
                <span id="salesCardGMPercentDiff" class="text-xl font-bold text-orange-600 dark:text-orange-300 text-right flex-1 font-mono">0%</span>
            </div>
        </div>

        <div class="flex justify-between items-center pt-2 border-t border-orange-200 dark:border-orange-700 text-xs">
            <span class="text-orange-700 dark:text-orange-300 font-medium">GM %</span>
            <span id="salesCardGMPercentBottom" class="font-bold text-orange-700 dark:text-orange-200 font-mono text-sm">0%</span>
        </div>
    </div>

</div>

<script>
// ========== HELPER FUNCTIONS ==========
if (typeof formatCurrency === 'undefined') {
    window.formatCurrency = function(num) {
        if (num === null || num === undefined) return '0';
        return Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    };
}

if (typeof formatPercent === 'undefined') {
    window.formatPercent = function(num) {
        if (num === null || num === undefined) return '0%';
        return parseFloat(num).toFixed(1) + '%';
    };
}

// ========== UPDATE SALES CARDS ==========
// Data source: SalesController@getSalesData
// Expected: data.cards.budget_qty, data.cards.sales_qty, data.cards.budget_amount,
//           data.cards.sales_amount, data.cards.budget_gm, data.cards.sales_gm
window.updateSalesCards = function(data) {
    if (!data || !data.cards) {
        console.error('❌ No card data received');
        return;
    }

    console.log('✅ Updating sales cards with:', data.cards);

    const budgetQty = data.cards.budget_qty    || 0;
    const budgetAmt = data.cards.budget_amount || 0;
    const budgetGM  = data.cards.budget_gm     || 0;
    const salesQty  = data.cards.sales_qty     || 0;
    const salesAmt  = data.cards.sales_amount  || 0;
    const salesGM   = data.cards.sales_gm      || 0;

    // ========== CARD 1: QUANTITY ==========
    const qtyAch = budgetQty > 0 ? ((salesQty / budgetQty) * 100).toFixed(1) : 0;

    document.getElementById('salesCardQty').innerText          = formatCurrency(salesQty);
    document.getElementById('salesCardBudgetQty').innerText    = formatCurrency(budgetQty);
    document.getElementById('salesCardQtyAch').innerText       = qtyAch + '%';
    document.getElementById('salesCardQtyVsBudget').innerText  = qtyAch + '%';

    // ========== CARD 2: AMOUNT ==========
    const amtAch = budgetAmt > 0 ? ((salesAmt / budgetAmt) * 100).toFixed(1) : 0;

    document.getElementById('salesCardAmount').innerText         = formatCurrency(salesAmt);
    document.getElementById('salesCardBudgetAmount').innerText   = formatCurrency(budgetAmt);
    document.getElementById('salesCardAmountAch').innerText      = amtAch + '%';
    document.getElementById('salesCardAmountVsBudget').innerText = amtAch + '%';

    // ========== CARD 3: GROSS MARGIN (IDR) ==========
    const gmAch = budgetGM > 0 ? ((salesGM / budgetGM) * 100).toFixed(1) : 0;

    document.getElementById('salesCardGM').innerText         = formatCurrency(salesGM);
    document.getElementById('salesCardBudgetGM').innerText   = formatCurrency(budgetGM);
    document.getElementById('salesCardGMAch').innerText      = gmAch + '%';
    document.getElementById('salesCardGMVsBudget').innerText = gmAch + '%';

    // ========== CARD 4: GROSS MARGIN (%) ==========
    const actualGMPct = salesAmt  > 0 ? (salesGM  / salesAmt)  * 100 : 0;
    const budgetGMPct = budgetAmt > 0 ? (budgetGM / budgetAmt) * 100 : 0;
    const gmPctDiff   = actualGMPct - budgetGMPct;

    document.getElementById('salesCardGMPercent').innerText       = formatPercent(actualGMPct);
    document.getElementById('salesCardBudgetGMPercent').innerText = formatPercent(budgetGMPct);
    document.getElementById('salesCardGMPercentDiff').innerText   = (gmPctDiff >= 0 ? '+' : '') + formatPercent(gmPctDiff);
    document.getElementById('salesCardGMPercentBottom').innerText = formatPercent(actualGMPct);

    console.log('✅ Sales cards updated successfully');
};

// ========== INITIAL LOAD ==========
@if(isset($salesData))
document.addEventListener('DOMContentLoaded', function() {
    console.log('📊 Initial sales data:', @json($salesData));
    updateSalesCards(@json($salesData));
});
@endif
</script>
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">

    {{-- CARD 1: TOTAL EXPENSE --}}
    <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-xl shadow-lg p-6 text-white">
        <div class="flex items-center justify-between mb-3">
            <p class="text-red-100 text-sm font-medium">Total Expense</p>
            <svg class="w-10 h-10 text-red-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
        </div>
        <h2 id="expCardTotal" class="text-4xl font-bold mb-2">0</h2>
        <div class="text-xs text-red-100">Total operational cost</div>
    </div>

    {{-- CARD 2: TOP DEPARTMENT --}}
    <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl shadow-lg p-6 text-white">
        <div class="flex items-center justify-between mb-3">
            <p class="text-orange-100 text-sm font-medium">Top Department</p>
            <svg class="w-10 h-10 text-orange-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
        </div>
        <h2 id="expCardTopDept" class="text-2xl font-bold mb-2">-</h2>
        <div class="text-xs text-orange-100">
            Amount: <span id="expCardTopDeptValue" class="font-semibold">Rp 0</span>
        </div>
    </div>

    {{-- CARD 3: AVERAGE PER DEPT --}}
    <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-xl shadow-lg p-6 text-white">
        <div class="flex items-center justify-between mb-3">
            <p class="text-yellow-100 text-sm font-medium">Avg per Department</p>
            <svg class="w-10 h-10 text-yellow-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
            </svg>
        </div>
        <h2 id="expCardAverage" class="text-4xl font-bold mb-2">0</h2>
        <div class="text-xs text-yellow-100">Average cost distribution</div>
    </div>

</div>

<script>
function updateExpenseCards(data) {
    if (!data || !data.cards) return;
    
    document.getElementById('expCardTotal').innerText = formatCurrency(data.cards.total);
    document.getElementById('expCardTopDept').innerText = data.cards.top_department || '-';
    document.getElementById('expCardTopDeptValue').innerText = formatCurrency(data.cards.top_department_value);
    document.getElementById('expCardAverage').innerText = formatCurrency(data.cards.average);
}
</script>
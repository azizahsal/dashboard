<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">

    {{-- CARD 1: TARGET --}}
    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white hover:shadow-2xl transition">
        <div class="flex items-center justify-between mb-3">
            <p class="text-blue-100 text-xl font-medium">Target</p>
            <svg class="w-10 h-10 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
        </div>
        <h2 id="prodCardTarget" class="text-4xl font-bold mb-2">0</h2>
        <div class="text-xs text-blue-100">Planned production</div>
    </div>

    {{-- CARD 2: RESULT (ACTUAL) --}}
    <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-6 text-white hover:shadow-2xl transition">
        <div class="flex items-center justify-between mb-3">
            <p class="text-purple-100 text-xl font-medium">Result</p>
            <svg class="w-10 h-10 text-purple-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
            </svg>
        </div>
        <h2 id="prodCardResult" class="text-4xl font-bold mb-2">0</h2>
        <div class="text-xs text-purple-100">Actual production</div>
    </div>

    {{-- CARD 3: ACHIEVEMENT ✅ UPDATED --}}
    <div id="prodCardAchContainer" class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white hover:shadow-2xl transition">
        <div class="flex items-center justify-between mb-3">
            <p class="text-green-100 text-xl font-medium">Achievement</p>
            <svg class="w-10 h-10 text-green-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
            </svg>
        </div>
        <h2 id="prodCardAchievement" class="text-4xl font-bold mb-2">0%</h2>
        <div class="text-xs text-green-100">Result vs Target</div>
    </div>

    {{-- CARD 4: PRODUCTS ✅ UPDATED --}}
<div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl shadow-lg p-6 text-white hover:shadow-2xl transition">
    <div class="flex items-center justify-between mb-3">
        <p class="text-orange-100 text-xl font-medium">Products</p>
        <svg class="w-10 h-10 text-orange-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
        </svg>
    </div>
    <h2 id="prodCardProducts" class="text-4xl font-bold mb-2">0 of 0</h2>
    <div class="text-xs text-orange-100">Products with result</div>
</div>

</div>

<script>
    if (typeof formatCurrency === 'undefined') {
    window.formatCurrency = function(num) {
        if (!num || num === 0) return '0';
        return Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    };
} 
function updateProductionCards(data) {
    if (!data || !data.cards) return;
    
    document.getElementById('prodCardTarget').innerText = formatCurrency(data.cards.target);
    document.getElementById('prodCardResult').innerText = formatCurrency(data.cards.result);
 // ✅ UPDATE PRODUCTS - Tampilkan "178 of 581"
    const productsWithResult = data.cards.products_with_result || 0;
    const totalProducts = data.cards.products || 0;
    document.getElementById('prodCardProducts').innerText = `${productsWithResult} of ${totalProducts}`;    
    // Achievement dengan warning
    const ach = data.cards.achievement;
    const achContainer = document.getElementById('prodCardAchContainer');
    document.getElementById('prodCardAchievement').innerText = ach + '%';
    
    if (ach < 70) {
        achContainer.className = 'bg-gradient-to-br from-red-500 to-red-600 rounded-xl shadow-lg p-6 text-white hover:shadow-2xl transition animate-pulse';
    } else if (ach >= 70 && ach < 85) {
        achContainer.className = 'bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-xl shadow-lg p-6 text-white hover:shadow-2xl transition';
    } else {
        achContainer.className = 'bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white hover:shadow-2xl transition';
    }
}
</script>
{{-- resources/views/inventory/partials/cards.blade.php --}}

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4 mb-8">

    {{-- CARD 1: RAW MATERIAL --}}
    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-5 text-white hover:shadow-2xl transition">
        <div class="flex items-center justify-between mb-3">
            <p class="text-white text-xl font-semibold">Raw Material</p>
            <div class="bg-white bg-opacity-20 p-2 rounded-lg">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
            </div>
        </div>
        <div class="space-y-2 mt-2">
            <div class="bg-white bg-opacity-10 rounded-lg px-3 py-2 flex justify-between items-center">
                <span class="text-xs text-blue-100">Products</span>
                <h2 id="cardRawMatQty" class="font-bold text-base leading-tight">0</h2>
            </div>
            <div class="bg-white bg-opacity-10 rounded-lg px-3 py-2 flex justify-between items-center">
                <span class="text-xs text-blue-100">Qty (KG)</span>
                <h2 id="cardRawMatUnitQty" class="font-bold text-base leading-tight">0</h2>
            </div>
            <div class="bg-white bg-opacity-10 rounded-lg px-3 py-2 flex justify-between items-center">
                <span class="text-xs text-blue-100">Amount</span>
                <h2 id="cardRawMatAmt" class="font-bold text-base leading-tight">0</h2>
            </div>
        </div>
    </div>

    {{-- CARD 2: FG-SOLID --}}
    <div class="bg-gradient-to-br from-pink-500 to-pink-600 rounded-xl shadow-lg p-5 text-white hover:shadow-2xl transition">
        <div class="flex items-center justify-between mb-3">
            <p class="text-white text-xl font-semibold">FG-Solid</p>
            <div class="bg-white bg-opacity-20 p-2 rounded-lg">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
            </div>
        </div>
        <div class="space-y-2 mt-2">
            <div class="bg-white bg-opacity-10 rounded-lg px-3 py-2 flex justify-between items-center">
                <span class="text-xs text-pink-100">Products</span>
                <h2 id="cardFgSolidQty" class="font-bold text-base leading-tight">0</h2>
            </div>
            <div class="bg-white bg-opacity-10 rounded-lg px-3 py-2 flex justify-between items-center">
                <span class="text-xs text-pink-100">Qty (KG)</span>
                <h2 id="cardFgSolidUnitQty" class="font-bold text-base leading-tight">0</h2>
            </div>
            <div class="bg-white bg-opacity-10 rounded-lg px-3 py-2 flex justify-between items-center">
                <span class="text-xs text-pink-100">Amount</span>
                <h2 id="cardFgSolidAmt" class="font-bold text-base leading-tight">0</h2>
            </div>
        </div>
    </div>

    {{-- CARD 3: FG-LIQUID --}}
    <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-5 text-white hover:shadow-2xl transition">
        <div class="flex items-center justify-between mb-3">
            <p class="text-white text-xl font-semibold">FG-Liquid</p>
            <div class="bg-white bg-opacity-20 p-2 rounded-lg">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                </svg>
            </div>
        </div>
        <div class="space-y-2 mt-2">
            <div class="bg-white bg-opacity-10 rounded-lg px-3 py-2 flex justify-between items-center">
                <span class="text-xs text-purple-100">Products</span>
                <h2 id="cardFgLiquidQty" class="font-bold text-base leading-tight">0</h2>
            </div>
            <div class="bg-white bg-opacity-10 rounded-lg px-3 py-2 flex justify-between items-center">
                <span class="text-xs text-purple-100">Qty (KG)</span>
                <h2 id="cardFgLiquidUnitQty" class="font-bold text-base leading-tight">0</h2>
            </div>
            <div class="bg-white bg-opacity-10 rounded-lg px-3 py-2 flex justify-between items-center">
                <span class="text-xs text-purple-100">Amount</span>
                <h2 id="cardFgLiquidAmt" class="font-bold text-base leading-tight">0</h2>
            </div>
        </div>
    </div>

    {{-- CARD 4: BASE-SOLID --}}
    <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-5 text-white hover:shadow-2xl transition">
        <div class="flex items-center justify-between mb-3">
            <p class="text-white text-xl font-semibold">Base-Solid</p>
            <div class="bg-white bg-opacity-20 p-2 rounded-lg">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
        </div>
        <div class="space-y-2 mt-2">
            <div class="bg-white bg-opacity-10 rounded-lg px-3 py-2 flex justify-between items-center">
                <span class="text-xs text-green-100">Products</span>
                <h2 id="cardBaseSolidQty" class="font-bold text-base leading-tight">0</h2>
            </div>
            <div class="bg-white bg-opacity-10 rounded-lg px-3 py-2 flex justify-between items-center">
                <span class="text-xs text-green-100">Qty (KG)</span>
                <h2 id="cardBaseSolidUnitQty" class="font-bold text-base leading-tight">0</h2>
            </div>
            <div class="bg-white bg-opacity-10 rounded-lg px-3 py-2 flex justify-between items-center">
                <span class="text-xs text-green-100">Amount</span>
                <h2 id="cardBaseSolidAmt" class="font-bold text-base leading-tight">0</h2>
            </div>
        </div>
    </div>

    {{-- CARD 5: BASE-LIQUID --}}
    <div class="bg-gradient-to-br from-teal-500 to-teal-600 rounded-xl shadow-lg p-5 text-white hover:shadow-2xl transition">
        <div class="flex items-center justify-between mb-3">
            <p class="text-white text-xl font-semibold">Base-Liquid</p>
            <div class="bg-white bg-opacity-20 p-2 rounded-lg">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                </svg>
            </div>
        </div>
        <div class="space-y-2 mt-2">
            <div class="bg-white bg-opacity-10 rounded-lg px-3 py-2 flex justify-between items-center">
                <span class="text-xs text-teal-100">Products</span>
                <h2 id="cardBaseLiquidQty" class="font-bold text-base leading-tight">0</h2>
            </div>
            <div class="bg-white bg-opacity-10 rounded-lg px-3 py-2 flex justify-between items-center">
                <span class="text-xs text-teal-100">Qty (KG)</span>
                <h2 id="cardBaseLiquidUnitQty" class="font-bold text-base leading-tight">0</h2>
            </div>
            <div class="bg-white bg-opacity-10 rounded-lg px-3 py-2 flex justify-between items-center">
                <span class="text-xs text-teal-100">Amount</span>
                <h2 id="cardBaseLiquidAmt" class="font-bold text-base leading-tight">0</h2>
            </div>
        </div>
    </div>

    {{-- CARD 6: PACKAGING --}}
    <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-xl shadow-lg p-5 text-white hover:shadow-2xl transition">
        <div class="flex items-center justify-between mb-3">
            <p class="text-white text-xl font-semibold">Packaging</p>
            <div class="bg-white bg-opacity-20 p-2 rounded-lg">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
            </div>
        </div>
        <div class="space-y-2 mt-2">
            <div class="bg-white bg-opacity-10 rounded-lg px-3 py-2 flex justify-between items-center">
                <span class="text-xs text-yellow-100">Products</span>
                <h2 id="cardPackagingQty" class="font-bold text-base leading-tight">0</h2>
            </div>
            <div class="bg-white bg-opacity-10 rounded-lg px-3 py-2 flex justify-between items-center">
                <span class="text-xs text-yellow-100">Qty (PCS)</span>
                <h2 id="cardPackagingUnitQty" class="font-bold text-base leading-tight">0</h2>
            </div>
            <div class="bg-white bg-opacity-10 rounded-lg px-3 py-2 flex justify-between items-center">
                <span class="text-xs text-yellow-100">Amount</span>
                <h2 id="cardPackagingAmt" class="font-bold text-base leading-tight">0</h2>
            </div>
        </div>
    </div>

    {{-- CARD 7: SPAREPARTS --}}
    <div class="bg-gradient-to-br from-gray-500 to-gray-600 rounded-xl shadow-lg p-5 text-white hover:shadow-2xl transition">
        <div class="flex items-center justify-between mb-3">
            <p class="text-white text-xl font-semibold">Spareparts</p>
            <div class="bg-white bg-opacity-20 p-2 rounded-lg">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
        </div>
        <div class="space-y-2 mt-2">
            <div class="bg-white bg-opacity-10 rounded-lg px-3 py-2 flex justify-between items-center">
                <span class="text-xs text-gray-100">Products</span>
                <h2 id="cardSparepartsQty" class="font-bold text-base leading-tight">0</h2>
            </div>
            <div class="bg-white bg-opacity-10 rounded-lg px-3 py-2 flex justify-between items-center">
                <span class="text-xs text-gray-100">Qty (PCS)</span>
                <h2 id="cardSparepartsUnitQty" class="font-bold text-base leading-tight">0</h2>
            </div>
            <div class="bg-white bg-opacity-10 rounded-lg px-3 py-2 flex justify-between items-center">
                <span class="text-xs text-gray-100">Amount</span>
                <h2 id="cardSparepartsAmt" class="font-bold text-base leading-tight">0</h2>
            </div>
        </div>
    </div>

    {{-- CARD 8: SOLAR --}}
    <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-xl shadow-lg p-5 text-white hover:shadow-2xl transition">
        <div class="flex items-center justify-between mb-3">
            <p class="text-white text-xl font-semibold">Solar</p>
            <div class="bg-white bg-opacity-20 p-2 rounded-lg">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.879 16.121A3 3 0 1012.015 11L11 14H9c0 .768.293 1.536.879 2.121z"/>
                </svg>
            </div>
        </div>
        <div class="space-y-2 mt-2">
            <div class="bg-white bg-opacity-10 rounded-lg px-3 py-2 flex justify-between items-center">
                <span class="text-xs text-red-100">Products</span>
                <h2 id="cardSolarQty" class="font-bold text-base leading-tight">0</h2>
            </div>
            <div class="bg-white bg-opacity-10 rounded-lg px-3 py-2 flex justify-between items-center">
                <span class="text-xs text-red-100">Qty (L)</span>
                <h2 id="cardSolarUnitQty" class="font-bold text-base leading-tight">0</h2>
            </div>
            <div class="bg-white bg-opacity-10 rounded-lg px-3 py-2 flex justify-between items-center">
                <span class="text-xs text-red-100">Amount</span>
                <h2 id="cardSolarAmt" class="font-bold text-base leading-tight">0</h2>
            </div>
        </div>
    </div>

    {{-- CARD 9: OTHERS --}}
    <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl shadow-lg p-5 text-white hover:shadow-2xl transition">
        <div class="flex items-center justify-between mb-3">
            <p class="text-white text-xl font-semibold">Others</p>
            <div class="bg-white bg-opacity-20 p-2 rounded-lg">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                </svg>
            </div>
        </div>
        <div class="space-y-2 mt-2">
            <div class="bg-white bg-opacity-10 rounded-lg px-3 py-2 flex justify-between items-center">
                <span class="text-xs text-orange-100">Products</span>
                <h2 id="cardOthersQty" class="font-bold text-base leading-tight">0</h2>
            </div>
            <div class="bg-white bg-opacity-10 rounded-lg px-3 py-2 flex justify-between items-center">
                <span class="text-xs text-orange-100">Qty</span>
                <h2 id="cardOthersUnitQty" class="font-bold text-base leading-tight">0</h2>
            </div>
            <div class="bg-white bg-opacity-10 rounded-lg px-3 py-2 flex justify-between items-center">
                <span class="text-xs text-orange-100">Amount</span>
                <h2 id="cardOthersAmt" class="font-bold text-base leading-tight">0</h2>
            </div>
        </div>
    </div>

    {{-- CARD 10: TOTAL SUMMARY --}}
    <div class="bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl shadow-lg p-5 text-white hover:shadow-2xl transition">
        <div class="flex items-center justify-between mb-3">
            <p class="text-white text-xl font-semibold">Total Summary</p>
            <div class="bg-white bg-opacity-20 p-2 rounded-lg">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                </svg>
            </div>
        </div>
        <div class="space-y-1">
            <div class="flex justify-between items-center bg-white bg-opacity-10 rounded-lg px-3 py-1">
                <span class="text-xs text-indigo-100">Products</span>
                <h2 id="cardTotalProduct" class="font-bold text-base">0</h2>
            </div>
            <div class="flex justify-between items-center bg-white bg-opacity-10 rounded-lg px-3 py-1">
                <span class="text-xs text-indigo-100">KG</span>
                <h2 id="cardTotalKG" class="font-bold text-base">0</h2>
            </div>
            <div class="flex justify-between items-center bg-white bg-opacity-10 rounded-lg px-3 py-1">
                <span class="text-xs text-indigo-100">PCS</span>
                <h2 id="cardTotalPCS" class="font-bold text-base">0</h2>
            </div>
            <div class="flex justify-between items-center bg-white bg-opacity-10 rounded-lg px-3 py-1">
                <span class="text-xs text-indigo-100">L</span>
                <h2 id="cardTotalL" class="font-bold text-base">0</h2>
            </div>
            <div class="flex justify-between items-center bg-white bg-opacity-10 rounded-lg px-3 py-1 border-t border-indigo-400 mt-1">
                <span class="text-xs text-indigo-100">Amount (IDR)</span>
                <h2 id="cardGrandTotal" class="font-bold text-sm">0</h2>
            </div>
        </div>
    </div>

</div>

<script>
window.formatNumberWithCommas = function(num) {
    if (num === null || num === undefined || isNaN(num)) return '0';
    return Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
};

// Shrink font sampai angka penuh muat — TANPA ellipsis, TANPA singkatan
window.autoResizeText = function(element, text) {
    element.style.whiteSpace   = 'nowrap';
    element.style.overflow     = 'visible';
    element.style.textOverflow = 'clip';
    element.style.display      = 'block';
    element.style.textAlign    = 'right';
    element.style.lineHeight   = '1.2';
    element.style.maxWidth     = '100%';

    // Mulai dari font besar, kecilkan sampai pas
    let size = 1.25;
    element.style.fontSize = size + 'rem';

    // Loop kecilkan font selama teks lebih lebar dari parent
    const parent = element.parentElement;
    if (!parent) return;

    let attempts = 0;
    while (element.scrollWidth > parent.clientWidth && size > 0.5 && attempts < 30) {
        size = Math.round((size - 0.05) * 100) / 100;
        element.style.fontSize = size + 'rem';
        attempts++;
    }
};

window.updateInventoryCards = function(data) {
    if (!data || !data.cards) { console.error('No card data received'); return; }

    // Set satu nilai ke satu elemen
    const setEl = (id, val) => {
        const el = document.getElementById(id);
        if (!el) return;
        const fv = formatNumberWithCommas(val || 0);
        el.innerText = fv;
        autoResizeText(el, fv);
    };

    // Products (distinct product count)
    setEl('cardRawMatQty',     data.cards.raw_material?.qty);
    setEl('cardFgSolidQty',    data.cards.fg_solid?.qty);
    setEl('cardFgLiquidQty',   data.cards.fg_liquid?.qty);
    setEl('cardBaseSolidQty',  data.cards.base_solid?.qty);
    setEl('cardBaseLiquidQty', data.cards.base_liquid?.qty);
    setEl('cardPackagingQty',  data.cards.packaging?.qty);
    setEl('cardSparepartsQty', data.cards.spareparts?.qty);
    setEl('cardSolarQty',      data.cards.solar?.qty);
    setEl('cardOthersQty',     data.cards.others?.qty);

    // Qty unit (KG/PCS/L — sum dari kolom Quantity)
    setEl('cardRawMatUnitQty',     data.cards.raw_material?.unit_qty);
    setEl('cardFgSolidUnitQty',    data.cards.fg_solid?.unit_qty);
    setEl('cardFgLiquidUnitQty',   data.cards.fg_liquid?.unit_qty);
    setEl('cardBaseSolidUnitQty',  data.cards.base_solid?.unit_qty);
    setEl('cardBaseLiquidUnitQty', data.cards.base_liquid?.unit_qty);
    setEl('cardPackagingUnitQty',  data.cards.packaging?.unit_qty);
    setEl('cardSparepartsUnitQty', data.cards.spareparts?.unit_qty);
    setEl('cardSolarUnitQty',      data.cards.solar?.unit_qty);
    setEl('cardOthersUnitQty',     data.cards.others?.unit_qty);

    // Amount
    setEl('cardRawMatAmt',     data.cards.raw_material?.amt);
    setEl('cardFgSolidAmt',    data.cards.fg_solid?.amt);
    setEl('cardFgLiquidAmt',   data.cards.fg_liquid?.amt);
    setEl('cardBaseSolidAmt',  data.cards.base_solid?.amt);
    setEl('cardBaseLiquidAmt', data.cards.base_liquid?.amt);
    setEl('cardPackagingAmt',  data.cards.packaging?.amt);
    setEl('cardSparepartsAmt', data.cards.spareparts?.amt);
    setEl('cardSolarAmt',      data.cards.solar?.amt);
    setEl('cardOthersAmt',     data.cards.others?.amt);

    // Total Summary
    setEl('cardTotalProduct', data.cards.total?.total_product);
    setEl('cardTotalKG',      data.cards.total?.qty_kg);
    setEl('cardTotalPCS',     data.cards.total?.qty_pcs);
    setEl('cardTotalL',       data.cards.total?.qty_l);
    setEl('cardGrandTotal',   data.cards.total?.amt_total);
};
</script>
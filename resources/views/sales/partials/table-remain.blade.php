{{-- resources/views/sales/partials/table-remain.blade.php --}}

<div class="bg-white dark:bg-slate-800 rounded-2xl shadow-xl p-6 border border-gray-200 dark:border-slate-700 mt-6">
    <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between mb-5 gap-4">
        <div class="flex items-center">
            <div class="bg-orange-500 p-3 rounded-xl mr-4 shadow-lg">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
            <div>
                <h3 class="text-xl font-bold text-gray-800 dark:text-white">On Hand (Remain) Details</h3>
                <p class="text-sm text-gray-600 dark:text-gray-300">Outstanding purchase orders</p>
            </div>
        </div>
        
        <div class="flex items-center gap-3 w-full lg:w-auto">
            {{-- Search Box --}}
            <div class="relative flex-1 lg:w-80">
                <input 
                    type="text" 
                    id="searchRemainTable" 
                    placeholder="Search by PO Number, Customer, or Product..." 
                    class="w-full pl-10 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-orange-500 dark:bg-slate-700 dark:text-white transition"
                >
                <svg class="w-5 h-5 absolute left-3 top-2.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
            
            {{-- Rows Per Page Selector --}}
            <select id="rowsPerPage" class="px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-orange-500 dark:bg-slate-700 dark:text-white transition">
                <option value="25">25 rows</option>
                <option value="50">50 rows</option>
            </select>
            
            {{-- Record Count Badge --}}
            <span id="remainRecordCount" class="px-3 py-2 bg-orange-100 dark:bg-orange-900 text-orange-800 dark:text-orange-200 text-sm font-semibold rounded-lg whitespace-nowrap">
                0 / 0 records
            </span>
        </div>
    </div>
    
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
            <thead class="bg-gray-50 dark:bg-slate-700">
                <tr>
                    {{-- PO Date: sortable (tanggal) --}}
                    <th onclick="remainSort('PODate')" class="px-4 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-300 uppercase tracking-wider whitespace-nowrap cursor-pointer hover:bg-gray-100 dark:hover:bg-slate-600 select-none transition-colors">
                        <div class="flex items-center gap-1">
                            PO Date
                            <span id="rsort-icon-PODate" class="text-gray-400">⇅</span>
                        </div>
                    </th>
                    {{-- Delivery Date: sortable (tanggal) --}}
                    <th onclick="remainSort('DateDlv')" class="px-4 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-300 uppercase tracking-wider whitespace-nowrap cursor-pointer hover:bg-gray-100 dark:hover:bg-slate-600 select-none transition-colors">
                        <div class="flex items-center gap-1">
                            Delivery Date
                            <span id="rsort-icon-DateDlv" class="text-gray-400">⇅</span>
                        </div>
                    </th>
                    {{-- PO Number: sortable (A-Z) --}}
                    <th onclick="remainSort('PONumber')" class="px-4 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-300 uppercase tracking-wider whitespace-nowrap cursor-pointer hover:bg-gray-100 dark:hover:bg-slate-600 select-none transition-colors">
                        <div class="flex items-center gap-1">
                            PO Number
                            <span id="rsort-icon-PONumber" class="text-gray-400">⇅</span>
                        </div>
                    </th>
                    {{-- Customer Name: sortable (A-Z) --}}
                    <th onclick="remainSort('CustomerName')" class="px-4 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-300 uppercase tracking-wider whitespace-nowrap cursor-pointer hover:bg-gray-100 dark:hover:bg-slate-600 select-none transition-colors">
                        <div class="flex items-center gap-1">
                            Customer Name
                            <span id="rsort-icon-CustomerName" class="text-gray-400">⇅</span>
                        </div>
                    </th>
                    {{-- Product Name: sortable (A-Z) --}}
                    <th onclick="remainSort('ProductName')" class="px-4 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-300 uppercase tracking-wider cursor-pointer hover:bg-gray-100 dark:hover:bg-slate-600 select-none transition-colors">
                        <div class="flex items-center gap-1">
                            Product Name
                            <span id="rsort-icon-ProductName" class="text-gray-400">⇅</span>
                        </div>
                    </th>
                    {{-- Remain Qty: sortable (angka) --}}
                    <th onclick="remainSort('RemainQty')" class="px-4 py-3 text-right text-xs font-bold text-gray-500 dark:text-gray-300 uppercase tracking-wider whitespace-nowrap cursor-pointer hover:bg-gray-100 dark:hover:bg-slate-600 select-none transition-colors">
                        <div class="flex items-center justify-end gap-1">
                            Remain Qty
                            <span id="rsort-icon-RemainQty" class="text-gray-400">⇅</span>
                        </div>
                    </th>
                    {{-- Remain Amount: sortable (angka) --}}
                    <th onclick="remainSort('RemainAmount')" class="px-4 py-3 text-right text-xs font-bold text-gray-500 dark:text-gray-300 uppercase tracking-wider whitespace-nowrap cursor-pointer hover:bg-gray-100 dark:hover:bg-slate-600 select-none transition-colors">
                        <div class="flex items-center justify-end gap-1">
                            Remain Amount
                            <span id="rsort-icon-RemainAmount" class="text-gray-400">⇅</span>
                        </div>
                    </th>
                    {{-- Remain GM: sortable (angka) --}}
                    <th onclick="remainSort('RemainGM')" class="px-4 py-3 text-right text-xs font-bold text-gray-500 dark:text-gray-300 uppercase tracking-wider whitespace-nowrap cursor-pointer hover:bg-gray-100 dark:hover:bg-slate-600 select-none transition-colors">
                        <div class="flex items-center justify-end gap-1">
                            Remain GM
                            <span id="rsort-icon-RemainGM" class="text-gray-400">⇅</span>
                        </div>
                    </th>
                </tr>
            </thead>
            <tbody id="remainTableBody" class="bg-white dark:bg-slate-800 divide-y divide-gray-200 dark:divide-gray-700">
                <tr>
                    <td colspan="8" class="px-4 py-12 text-center">
                        <div class="flex flex-col items-center">
                            <svg class="w-12 h-12 mb-3 text-gray-400 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                            <p class="text-gray-500 dark:text-gray-400">Loading data...</p>
                        </div>
                    </td>
                </tr>
            </tbody>
            {{-- TOTAL ROW (semua data, bukan hanya halaman aktif) --}}
            <tfoot id="remainTableFoot" class="bg-orange-50 dark:bg-orange-900/30 border-t-2 border-orange-300 dark:border-orange-700" style="display:none;">
                <tr>
                    <td colspan="5" class="px-4 py-3 text-sm font-bold text-orange-800 dark:text-orange-200 uppercase tracking-wider">
                        Total All Records (<span id="totalRowCount">0</span> records)
                    </td>
                    <td class="px-4 py-3 text-sm text-right font-bold text-orange-700 dark:text-orange-300 whitespace-nowrap" id="totalRemainQty">-</td>
                    <td class="px-4 py-3 text-sm text-right font-bold text-orange-700 dark:text-orange-300 whitespace-nowrap" id="totalRemainAmount">-</td>
                    <td class="px-4 py-3 text-sm text-right font-bold text-orange-700 dark:text-orange-300 whitespace-nowrap" id="totalRemainGM">-</td>
                </tr>
            </tfoot>
        </table>
    </div>
    
    {{-- Pagination Controls --}}
    <div id="paginationControls" class="mt-6 flex flex-col sm:flex-row items-center justify-between gap-4 border-t border-gray-200 dark:border-gray-700 pt-4" style="display: none;">
        <div class="text-sm text-gray-600 dark:text-gray-400">
            Showing <span id="showingStart" class="font-semibold text-gray-900 dark:text-white">1</span> 
            to <span id="showingEnd" class="font-semibold text-gray-900 dark:text-white">25</span> 
            of <span id="totalRecords" class="font-semibold text-gray-900 dark:text-white">0</span> records
        </div>
        
        <div class="flex items-center gap-2">
            <button id="firstPageBtn" class="px-3 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-slate-700 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-slate-600 transition disabled:opacity-50 disabled:cursor-not-allowed">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
                </svg>
            </button>
            <button id="prevPageBtn" class="px-3 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-slate-700 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-slate-600 transition disabled:opacity-50 disabled:cursor-not-allowed">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>
            <div class="flex items-center gap-2">
                <span class="text-sm text-gray-600 dark:text-gray-400">Page</span>
                <input type="number" id="currentPageInput" min="1" value="1" class="w-16 px-2 py-1 text-sm text-center border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-slate-700 dark:text-white focus:ring-2 focus:ring-orange-500 transition">
                <span class="text-sm text-gray-600 dark:text-gray-400">of <span id="totalPages" class="font-semibold text-gray-900 dark:text-white">1</span></span>
            </div>
            <button id="nextPageBtn" class="px-3 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-slate-700 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-slate-600 transition disabled:opacity-50 disabled:cursor-not-allowed">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
            <button id="lastPageBtn" class="px-3 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-slate-700 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-slate-600 transition disabled:opacity-50 disabled:cursor-not-allowed">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"/>
                </svg>
            </button>
        </div>
    </div>
</div>

<script>
// ========== FORMAT DATE ==========
function formatDate(dateStr) {
    if (!dateStr || dateStr === '-') return '-';
    const date = new Date(dateStr);
    if (isNaN(date)) return dateStr;
    return date.toLocaleDateString('en-GB', {
        day: '2-digit', month: 'short', year: 'numeric'
    });
}

// ========== SORT STATE ==========
let remainSortColumn    = null;
let remainSortDirection = 'asc';

// Kolom numerik
const remainNumericCols = ['RemainQty', 'RemainAmount', 'RemainGM'];
// Kolom tanggal
const remainDateCols    = ['PODate', 'DateDlv'];

// ========== SORT FUNCTION ==========
function remainSort(column) {
    if (remainSortColumn === column) {
        remainSortDirection = remainSortDirection === 'asc' ? 'desc' : 'asc';
    } else {
        remainSortColumn    = column;
        remainSortDirection = 'asc';
    }

    // Reset semua icon
    document.querySelectorAll('[id^="rsort-icon-"]').forEach(icon => {
        icon.textContent = '⇅';
        icon.classList.remove('text-orange-500', 'dark:text-orange-300');
        icon.classList.add('text-gray-400');
    });

    // Set icon aktif
    const activeIcon = document.getElementById(`rsort-icon-${column}`);
    if (activeIcon) {
        activeIcon.textContent = remainSortDirection === 'asc' ? '↑' : '↓';
        activeIcon.classList.remove('text-gray-400');
        activeIcon.classList.add('text-orange-500', 'dark:text-orange-300');
    }

    applySortToFiltered();
    remainTableState.currentPage = 1;
    renderRemainTable();
}

// ========== APPLY SORT TO filteredData ==========
function applySortToFiltered() {
    if (!remainSortColumn) return;

    remainTableState.filteredData.sort((a, b) => {
        let valA = a[remainSortColumn] ?? '';
        let valB = b[remainSortColumn] ?? '';

        if (remainNumericCols.includes(remainSortColumn)) {
            valA = parseFloat(valA) || 0;
            valB = parseFloat(valB) || 0;
            return remainSortDirection === 'asc' ? valA - valB : valB - valA;
        } else if (remainDateCols.includes(remainSortColumn)) {
            valA = valA ? new Date(valA).getTime() : 0;
            valB = valB ? new Date(valB).getTime() : 0;
            return remainSortDirection === 'asc' ? valA - valB : valB - valA;
        } else {
            valA = String(valA).toLowerCase();
            valB = String(valB).toLowerCase();
            if (valA < valB) return remainSortDirection === 'asc' ? -1 : 1;
            if (valA > valB) return remainSortDirection === 'asc' ? 1 : -1;
            return 0;
        }
    });
}

// ========== PAGINATION STATE ==========
let remainTableState = {
    allData      : [],
    filteredData : [],
    currentPage  : 1,
    rowsPerPage  : 25,
    totalPages   : 1
};

// ========== UPDATE REMAIN TABLE ==========
function updateRemainTable(data) {
    if (!data || !data.remain_details) {
        console.error('❌ No remain_details in data');
        return;
    }

    remainTableState.allData      = data.remain_details;
    remainTableState.filteredData = [...data.remain_details];
    remainTableState.currentPage  = 1;

    const searchInput = document.getElementById('searchRemainTable');
    if (searchInput) searchInput.value = '';

    // Terapkan sort aktif jika ada
    if (remainSortColumn) applySortToFiltered();

    renderRemainTable();
}

// ========== UPDATE TOTAL ROW ==========
function updateRemainTotals(data) {
    const tfoot = document.getElementById('remainTableFoot');
    if (!tfoot) return;

    if (!data || data.length === 0) {
        tfoot.style.display = 'none';
        return;
    }

    const totalQty    = data.reduce((sum, item) => sum + parseFloat(item.RemainQty    || 0), 0);
    const totalAmount = data.reduce((sum, item) => sum + parseFloat(item.RemainAmount || 0), 0);
    const totalGM     = data.reduce((sum, item) => sum + parseFloat(item.RemainGM     || 0), 0);

    document.getElementById('totalRowCount').textContent    = data.length.toLocaleString('en-US');
    document.getElementById('totalRemainQty').textContent   = totalQty.toLocaleString('en-US',    { minimumFractionDigits: 3, maximumFractionDigits: 3 });
    document.getElementById('totalRemainAmount').textContent = totalAmount.toLocaleString('en-US', { minimumFractionDigits: 3, maximumFractionDigits: 3 });
    document.getElementById('totalRemainGM').textContent    = totalGM.toLocaleString('en-US',     { minimumFractionDigits: 3, maximumFractionDigits: 3 });

    tfoot.style.display = '';
}

// ========== RENDER TABLE ==========
function renderRemainTable() {
    const tbody             = document.getElementById('remainTableBody');
    const countBadge        = document.getElementById('remainRecordCount');
    const paginationControls = document.getElementById('paginationControls');

    if (!tbody) return;

    const data        = remainTableState.filteredData;
    const rowsPerPage = remainTableState.rowsPerPage;
    const totalRecords = data.length;
    const totalPages   = Math.ceil(totalRecords / rowsPerPage);
    const currentPage  = Math.min(remainTableState.currentPage, totalPages || 1);

    remainTableState.totalPages   = totalPages;
    remainTableState.currentPage  = currentPage;

    if (countBadge) {
        countBadge.textContent = `${totalRecords} record${totalRecords !== 1 ? 's' : ''}`;
    }

    if (totalRecords === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="8" class="px-4 py-12 text-center">
                    <div class="flex flex-col items-center">
                        <svg class="w-16 h-16 mb-4 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                        </svg>
                        <p class="text-lg font-semibold text-gray-700 dark:text-gray-300 mb-2">No Remain Data Available</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">There are no outstanding orders for the selected period.</p>
                        <p class="text-xs text-gray-400 dark:text-gray-500 mt-3">💡 Try selecting a different year or month</p>
                    </div>
                </td>
            </tr>
        `;
        paginationControls.style.display = 'none';
        return;
    }

    const startIdx = (currentPage - 1) * rowsPerPage;
    const endIdx   = Math.min(startIdx + rowsPerPage, totalRecords);
    const pageData = data.slice(startIdx, endIdx);

    tbody.innerHTML = pageData.map(item => `
        <tr class="hover:bg-gray-50 dark:hover:bg-slate-700 transition">
            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100 whitespace-nowrap">${formatDate(item.PODate)}</td>
            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100 whitespace-nowrap">${formatDate(item.DateDlv)}</td>
            <td class="px-4 py-3 text-sm font-medium text-blue-600 dark:text-blue-400 whitespace-nowrap">${item.PONumber || '-'}</td>
            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100 whitespace-nowrap">${item.CustomerName || '-'}</td>
            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">${item.ProductName || '-'}</td>
            <td class="px-4 py-3 text-sm text-right font-semibold text-orange-600 dark:text-orange-400 whitespace-nowrap">${parseFloat(item.RemainQty || 0).toLocaleString('en-US', {minimumFractionDigits: 3, maximumFractionDigits: 3})}</td>
            <td class="px-4 py-3 text-sm text-right text-gray-900 dark:text-gray-100 whitespace-nowrap">${parseFloat(item.RemainAmount || 0).toLocaleString('en-US', {minimumFractionDigits: 3, maximumFractionDigits: 3})}</td>
            <td class="px-4 py-3 text-sm text-right text-gray-900 dark:text-gray-100 whitespace-nowrap">${parseFloat(item.RemainGM || 0).toLocaleString('en-US', {minimumFractionDigits: 3, maximumFractionDigits: 3})}</td>
        </tr>
    `).join('');

    paginationControls.style.display = 'flex';
    updatePaginationControls(startIdx + 1, endIdx, totalRecords, currentPage, totalPages);

    // Update total — selalu berdasarkan filteredData (semua halaman)
    updateRemainTotals(remainTableState.filteredData);
}

// ========== UPDATE PAGINATION CONTROLS ==========
function updatePaginationControls(start, end, total, current, totalPages) {
    document.getElementById('showingStart').textContent      = start;
    document.getElementById('showingEnd').textContent        = end;
    document.getElementById('totalRecords').textContent      = total;
    document.getElementById('currentPageInput').value        = current;
    document.getElementById('currentPageInput').max          = totalPages;
    document.getElementById('totalPages').textContent        = totalPages;

    document.getElementById('firstPageBtn').disabled = current === 1;
    document.getElementById('prevPageBtn').disabled  = current === 1;
    document.getElementById('nextPageBtn').disabled  = current === totalPages;
    document.getElementById('lastPageBtn').disabled  = current === totalPages;
}

// ========== EVENT LISTENERS ==========
document.addEventListener('DOMContentLoaded', function() {

    document.getElementById('firstPageBtn')?.addEventListener('click', () => {
        remainTableState.currentPage = 1;
        renderRemainTable();
    });

    document.getElementById('prevPageBtn')?.addEventListener('click', () => {
        if (remainTableState.currentPage > 1) { remainTableState.currentPage--; renderRemainTable(); }
    });

    document.getElementById('nextPageBtn')?.addEventListener('click', () => {
        if (remainTableState.currentPage < remainTableState.totalPages) { remainTableState.currentPage++; renderRemainTable(); }
    });

    document.getElementById('lastPageBtn')?.addEventListener('click', () => {
        remainTableState.currentPage = remainTableState.totalPages;
        renderRemainTable();
    });

    document.getElementById('currentPageInput')?.addEventListener('change', function() {
        let page = parseInt(this.value);
        if (page < 1) page = 1;
        if (page > remainTableState.totalPages) page = remainTableState.totalPages;
        remainTableState.currentPage = page;
        this.value = page;
        renderRemainTable();
    });

    document.getElementById('rowsPerPage')?.addEventListener('change', function() {
        remainTableState.rowsPerPage = parseInt(this.value);
        remainTableState.currentPage = 1;
        renderRemainTable();
    });

    // Search + re-apply sort
    document.getElementById('searchRemainTable')?.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase().trim();

        remainTableState.filteredData = searchTerm === ''
            ? [...remainTableState.allData]
            : remainTableState.allData.filter(item =>
                (item.PONumber     || '').toLowerCase().includes(searchTerm) ||
                (item.CustomerName || '').toLowerCase().includes(searchTerm) ||
                (item.ProductName  || '').toLowerCase().includes(searchTerm)
            );

        // Re-apply sort aktif
        if (remainSortColumn) applySortToFiltered();

        remainTableState.currentPage = 1;
        renderRemainTable();
    });
});
</script>
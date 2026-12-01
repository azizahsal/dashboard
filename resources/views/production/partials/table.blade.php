{{-- resources/views/production/partials/table.blade.php --}}

<div class="bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-gray-200 dark:border-slate-600 overflow-hidden">
    
    {{-- TABLE HEADER --}}
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 dark:from-indigo-800 dark:to-purple-800 px-6 py-5">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <div class="bg-white/20 p-3 rounded-xl mr-4">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-white">Production Details</h3>
                    <p class="text-sm text-indigo-100">Complete production records</p>
                </div>
            </div>
            
            {{-- SEARCH BOX --}}
            <div class="relative">
                <input 
                    type="text" 
                    id="productionTableSearch" 
                    placeholder="Search product..." 
                    class="bg-white/20 text-white placeholder-indigo-200 border border-white/30 rounded-lg px-4 py-2 pl-10 focus:outline-none focus:ring-2 focus:ring-white/50 w-64"
                >
                <svg class="w-5 h-5 text-indigo-200 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- TABLE CONTAINER --}}
    <div class="overflow-x-auto">
        <table id="productionTable" class="w-full">
            <thead class="bg-gray-50 dark:bg-slate-700 border-b border-gray-200 dark:border-slate-600">
                <tr>
                    {{-- ✅ nama kolom sesuai data objek dari controller --}}
                    <th onclick="sortTable('ProductCode')" class="px-6 py-4 text-left text-xs font-bold text-gray-700 dark:text-gray-200 uppercase tracking-wider cursor-pointer hover:bg-gray-100 dark:hover:bg-slate-600 select-none transition-colors">
                        <div class="flex items-center gap-1">Product Code <span id="sort-icon-ProductCode" class="text-gray-400">⇅</span></div>
                    </th>
                    <th onclick="sortTable('ProductName')" class="px-6 py-4 text-left text-xs font-bold text-gray-700 dark:text-gray-200 uppercase tracking-wider cursor-pointer hover:bg-gray-100 dark:hover:bg-slate-600 select-none transition-colors">
                        <div class="flex items-center gap-1">Product Name <span id="sort-icon-ProductName" class="text-gray-400">⇅</span></div>
                    </th>
                    <th onclick="sortTable('Batch')" class="px-6 py-4 text-left text-xs font-bold text-gray-700 dark:text-gray-200 uppercase tracking-wider cursor-pointer hover:bg-gray-100 dark:hover:bg-slate-600 select-none transition-colors">
                        <div class="flex items-center gap-1">Batch <span id="sort-icon-Batch" class="text-gray-400">⇅</span></div>
                    </th>
                    <th onclick="sortTable('Target')" class="px-6 py-4 text-right text-xs font-bold text-gray-700 dark:text-gray-200 uppercase tracking-wider cursor-pointer hover:bg-gray-100 dark:hover:bg-slate-600 select-none transition-colors">
                        <div class="flex items-center justify-end gap-1">RM Use <span id="sort-icon-Target" class="text-gray-400">⇅</span></div>
                    </th>
                    <th onclick="sortTable('Result')" class="px-6 py-4 text-right text-xs font-bold text-gray-700 dark:text-gray-200 uppercase tracking-wider cursor-pointer hover:bg-gray-100 dark:hover:bg-slate-600 select-none transition-colors">
                        <div class="flex items-center justify-end gap-1">FG Result <span id="sort-icon-Result" class="text-gray-400">⇅</span></div>
                    </th>
                    <th onclick="sortTable('Yield')" class="px-6 py-4 text-right text-xs font-bold text-gray-700 dark:text-gray-200 uppercase tracking-wider cursor-pointer hover:bg-gray-100 dark:hover:bg-slate-600 select-none transition-colors">
                        <div class="flex items-center justify-end gap-1">% Yield <span id="sort-icon-Yield" class="text-gray-400">⇅</span></div>
                    </th>
                    {{-- FGCat: tidak pakai sort, pakai filter klik --}}
                    <th class="px-6 py-4 text-center text-xs font-bold text-gray-700 dark:text-gray-200 uppercase tracking-wider">
                        Category
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white dark:bg-slate-800 divide-y divide-gray-200 dark:divide-slate-700" id="productionTableBody">
                {{-- populated dari JS --}}
            </tbody>
        </table>
    </div>

    {{-- TABLE FOOTER (PAGINATION) --}}
    <div class="bg-gray-50 dark:bg-slate-700 px-6 py-4 border-t border-gray-200 dark:border-slate-600">
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="text-sm text-gray-600 dark:text-gray-300">
                Showing <span id="tableShowingStart" class="font-semibold">0</span> - <span id="tableShowingEnd" class="font-semibold">0</span> of <span id="tableTotalCount" class="font-semibold">0</span> records
            </div>
            <div class="flex items-center gap-2">
                <button id="btnFirstPage" onclick="goToFirstPage()" class="px-3 py-2 rounded-lg bg-white dark:bg-slate-600 border border-gray-300 dark:border-slate-500 text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-slate-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/></svg>
                </button>
                <button id="btnPrevPage" onclick="goToPrevPage()" class="px-3 py-2 rounded-lg bg-white dark:bg-slate-600 border border-gray-300 dark:border-slate-500 text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-slate-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <div class="px-4 py-2 bg-indigo-100 dark:bg-indigo-900 text-indigo-800 dark:text-indigo-200 rounded-lg font-semibold text-sm">
                    Page <span id="currentPageNumber">1</span> of <span id="totalPageNumber">1</span>
                </div>
                <button id="btnNextPage" onclick="goToNextPage()" class="px-3 py-2 rounded-lg bg-white dark:bg-slate-600 border border-gray-300 dark:border-slate-500 text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-slate-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>
                <button id="btnLastPage" onclick="goToLastPage()" class="px-3 py-2 rounded-lg bg-white dark:bg-slate-600 border border-gray-300 dark:border-slate-500 text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-slate-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"/></svg>
                </button>
            </div>
            <div class="flex items-center gap-2">
                <label class="text-sm text-gray-600 dark:text-gray-300">Per page:</label>
                <select id="recordsPerPage" onchange="changeRecordsPerPage()" class="px-3 py-2 rounded-lg bg-white dark:bg-slate-600 border border-gray-300 dark:border-slate-500 text-gray-700 dark:text-gray-200 text-sm focus:ring-2 focus:ring-indigo-500">
                    <option value="10">10</option>
                    <option value="25" selected>25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
            </div>
        </div>
    </div>

</div>

<script>
let productionTableData = [];
let filteredTableData   = [];
let currentPage         = 1;
let recordsPerPage      = 25;

// ========== SORT STATE ==========
let sortColumn    = null;
let sortDirection = 'asc';

// Kolom numerik
const numericColumns = ['Target', 'Result', 'Yield'];

// ========== SORT TABLE ==========
function sortTable(column) {
    if (sortColumn === column) {
        sortDirection = sortDirection === 'asc' ? 'desc' : 'asc';
    } else {
        sortColumn    = column;
        sortDirection = 'asc';
    }

    // Reset semua icon
    document.querySelectorAll('[id^="sort-icon-"]').forEach(icon => {
        icon.textContent = '⇅';
        icon.classList.remove('text-indigo-500', 'dark:text-indigo-300');
        icon.classList.add('text-gray-400');
    });

    // Set icon aktif
    const activeIcon = document.getElementById(`sort-icon-${column}`);
    if (activeIcon) {
        activeIcon.textContent = sortDirection === 'asc' ? '↑' : '↓';
        activeIcon.classList.remove('text-gray-400');
        activeIcon.classList.add('text-indigo-500', 'dark:text-indigo-300');
    }

    applySortToFiltered();
    currentPage = 1;
    renderProductionTable();
}

// ========== APPLY SORT ==========
function applySortToFiltered() {
    if (!sortColumn) return;
    filteredTableData.sort((a, b) => {
        let valA = a[sortColumn] ?? '';
        let valB = b[sortColumn] ?? '';
        if (numericColumns.includes(sortColumn)) {
            valA = parseFloat(valA) || 0;
            valB = parseFloat(valB) || 0;
            return sortDirection === 'asc' ? valA - valB : valB - valA;
        } else {
            valA = String(valA).toLowerCase();
            valB = String(valB).toLowerCase();
            if (valA < valB) return sortDirection === 'asc' ? -1 : 1;
            if (valA > valB) return sortDirection === 'asc' ? 1 : -1;
            return 0;
        }
    });
}

// ========== UPDATE TABLE (✅ hanya 1 definisi) ==========
function updateProductionTable(data) {
    if (!data || !data.table) {
        console.warn('⚠️ No table data received');
        return;
    }
    console.log('📋 Updating production table with', data.table.length, 'records');

    productionTableData = data.table;
    filteredTableData   = [...data.table];
    currentPage         = 1;

    if (sortColumn) applySortToFiltered();
    renderProductionTable();
}

// ========== RENDER TABLE ==========
function renderProductionTable() {
    const tbody = document.getElementById('productionTableBody');
    if (!tbody) return;

    if (!filteredTableData || filteredTableData.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="7" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                    <svg class="w-16 h-16 mx-auto mb-4 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                    </svg>
                    <p class="text-lg font-semibold">No production data available</p>
                    <p class="text-sm mt-1">Try adjusting your filters</p>
                </td>
            </tr>
        `;
        updatePaginationControls(0, 0, 0);
        return;
    }

    const totalRecords = filteredTableData.length;
    const totalPages   = Math.ceil(totalRecords / recordsPerPage);
    const startIndex   = (currentPage - 1) * recordsPerPage;
    const endIndex     = Math.min(startIndex + recordsPerPage, totalRecords);
    const pageData     = filteredTableData.slice(startIndex, endIndex);

    let html = '';
    pageData.forEach(row => {
        const yieldPercent = parseFloat(row.Yield || 0);
        let yieldBadgeClass = 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200';
        if      (yieldPercent >= 95) yieldBadgeClass = 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200';
        else if (yieldPercent >= 85) yieldBadgeClass = 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200';
        else if (yieldPercent >= 75) yieldBadgeClass = 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200';
        else                         yieldBadgeClass = 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200';

        html += `
            <tr class="hover:bg-gray-50 dark:hover:bg-slate-700 transition-colors duration-150">
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm font-semibold text-gray-900 dark:text-gray-100">${row.ProductCode || '-'}</div>
                </td>
                <td class="px-6 py-4">
                    <div class="text-sm text-gray-900 dark:text-gray-100 max-w-xs truncate" title="${row.ProductName || '-'}">${row.ProductName || '-'}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-700 dark:text-gray-300">${row.Batch || '-'}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right">
                    <div class="text-sm font-medium text-blue-600 dark:text-blue-400">${formatNumber(row.Target || 0)}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right">
                    <div class="text-sm font-medium text-green-600 dark:text-green-400">${formatNumber(row.Result || 0)}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold ${yieldBadgeClass}">
                        ${formatNumber(yieldPercent)}%
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-center">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200">
                        ${row.FGCat || '-'}
                    </span>
                </td>
            </tr>
        `;
    });

    tbody.innerHTML = html;
    updatePaginationControls(startIndex + 1, endIndex, totalRecords);
}

// ========== PAGINATION CONTROLS ==========
function updatePaginationControls(start, end, total) {
    const totalPages = Math.ceil(total / recordsPerPage);

    document.getElementById('tableShowingStart').textContent = total > 0 ? formatNumber(start) : '0';
    document.getElementById('tableShowingEnd').textContent   = formatNumber(end);
    document.getElementById('tableTotalCount').textContent   = formatNumber(total);
    document.getElementById('currentPageNumber').textContent = total > 0 ? currentPage : '0';
    document.getElementById('totalPageNumber').textContent   = totalPages > 0 ? totalPages : '1';

    document.getElementById('btnFirstPage').disabled = currentPage <= 1;
    document.getElementById('btnPrevPage').disabled  = currentPage <= 1;
    document.getElementById('btnNextPage').disabled  = currentPage >= totalPages;
    document.getElementById('btnLastPage').disabled  = currentPage >= totalPages;
}

function goToFirstPage() { if (currentPage > 1) { currentPage = 1; renderProductionTable(); } }
function goToPrevPage()  { if (currentPage > 1) { currentPage--; renderProductionTable(); } }
function goToNextPage()  { const tp = Math.ceil(filteredTableData.length / recordsPerPage); if (currentPage < tp) { currentPage++; renderProductionTable(); } }
function goToLastPage()  { const tp = Math.ceil(filteredTableData.length / recordsPerPage); if (currentPage < tp) { currentPage = tp; renderProductionTable(); } }

function changeRecordsPerPage() {
    recordsPerPage = parseInt(document.getElementById('recordsPerPage').value);
    currentPage = 1;
    renderProductionTable();
}

// ========== SEARCH ==========
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('productionTableSearch')?.addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase().trim();

        filteredTableData = searchTerm === ''
            ? [...productionTableData]
            : productionTableData.filter(row =>
                (row.ProductCode || '').toLowerCase().includes(searchTerm) ||
                (row.ProductName || '').toLowerCase().includes(searchTerm) ||
                (row.Batch       || '').toLowerCase().includes(searchTerm) ||
                (row.FGCat       || '').toLowerCase().includes(searchTerm)
            );

        if (sortColumn) applySortToFiltered();
        currentPage = 1;
        renderProductionTable();
    });
});
</script>
{{-- resources/views/sales/index.blade.php --}}

@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    
    {{-- Header & Filter --}}
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center mb-6 gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-800 dark:text-white">💰 Sales Dashboard</h1>
            <p class="text-gray-600 dark:text-gray-400 mt-2">Sales Performance & Analysis</p>
        </div>
        
        <div class="flex flex-wrap gap-3">
            {{-- Filter Class --}}
            <select id="filterClass" class="px-4 py-2 border rounded-lg dark:bg-slate-700 dark:text-white dark:border-slate-600 focus:ring-2 focus:ring-blue-500 transition">
                <option value="">All Classes</option>
                @foreach($classes as $cls)
                    <option value="{{ $cls }}">{{ $cls }}</option>
                @endforeach
            </select>
            
            {{-- Filter Category (Dynamic) --}}
            <select id="filterCategory" class="px-4 py-2 border rounded-lg dark:bg-slate-700 dark:text-white dark:border-slate-600 focus:ring-2 focus:ring-blue-500 transition">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}">{{ $cat }}</option>
                @endforeach
            </select>
            
            {{-- Reset Button --}}
            <button id="resetFilters" class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition">
                <svg class="w-5 h-5 inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                Reset
            </button>
        </div>
    </div>

    {{-- Cards --}}
    @include('sales.partials.cards')

    {{-- Charts --}}
    @include('sales.partials.charts')

    {{-- Remain Details Table --}}
    @include('sales.partials.table-remain')

</div>

<script>
// ========== INITIALIZE ON PAGE LOAD ==========
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
        loadSalesData();
    }, 100);
});

// ========== LISTEN TO FILTER CHANGES ==========
document.getElementById('yearSelect')?.addEventListener('change', loadSalesData);
document.getElementById('monthSelect')?.addEventListener('change', loadSalesData);

// ✅ DYNAMIC CATEGORY: ketika Class berubah, load categories yang berhubungan
document.getElementById('filterClass')?.addEventListener('change', function() {
    const selectedClass = this.value;
    loadCategoriesByClass(selectedClass);
    loadSalesData();
});

document.getElementById('filterCategory')?.addEventListener('change', loadSalesData);

// ========== RESET FILTERS ==========
document.getElementById('resetFilters')?.addEventListener('click', function() {
    document.getElementById('filterClass').value = '';
    document.getElementById('filterCategory').value = '';
    loadCategoriesByClass(''); // Reset ke semua categories
    loadSalesData();
});

// ========== LOAD CATEGORIES BY CLASS (DYNAMIC) ==========
function loadCategoriesByClass(classValue) {
    const categorySelect = document.getElementById('filterCategory');
    const currentCategory = categorySelect.value; // Simpan pilihan sekarang
    
    console.log('📥 Loading categories for class:', classValue || 'All');
    
    fetch(`/sales/categories-by-class?class=${encodeURIComponent(classValue)}`)
        .then(res => res.json())
        .then(categories => {
            console.log('✅ Categories received:', categories);
            
            // Clear dan rebuild options
            categorySelect.innerHTML = '<option value="">All Categories</option>';
            
            categories.forEach(cat => {
                const option = document.createElement('option');
                option.value = cat;
                option.textContent = cat;
                
                // Restore pilihan sebelumnya jika masih ada
                if (cat === currentCategory) {
                    option.selected = true;
                }
                
                categorySelect.appendChild(option);
            });
        })
        .catch(err => {
            console.error('❌ Error loading categories:', err);
        });
}

// ========== LOAD SALES DATA ==========
function loadSalesData() {
    const year = document.getElementById('yearSelect')?.value || new Date().getFullYear();
    const month = document.getElementById('monthSelect')?.value || 0;
    const classFilter = document.getElementById('filterClass')?.value || '';
    const categoryFilter = document.getElementById('filterCategory')?.value || '';
    
    console.log('📤 Loading sales data:', { year, month, class: classFilter, category: categoryFilter });
    
    // Show loading state
    const chartContainers = document.querySelectorAll('.bg-gradient-to-br');
    chartContainers.forEach(container => {
        container.style.opacity = '0.6';
    });
    
    fetch(`/sales/data?year=${year}&month=${month}&class=${encodeURIComponent(classFilter)}&category=${encodeURIComponent(categoryFilter)}`)
        .then(res => {
            if (!res.ok) throw new Error(`HTTP error! status: ${res.status}`);
            return res.json();
        })
        .then(data => {
            console.log('📊 Data received:', data);
            
            // Update cards
            if (typeof updateSalesCards === 'function') {
                updateSalesCards(data);
            }
            
            // Update charts
            if (typeof updateSalesCharts === 'function') {
                updateSalesCharts(data);
            }
            
            // Update table (function defined in table-remain.blade.php)
            if (typeof updateRemainTable === 'function') {
                updateRemainTable(data);
            }
            
            // Remove loading state
            chartContainers.forEach(container => {
                container.style.opacity = '1';
            });
        })
        .catch(err => {
            console.error('❌ Error loading sales data:', err);
            chartContainers.forEach(container => {
                container.style.opacity = '1';
            });
        });
}
</script>
@endsection
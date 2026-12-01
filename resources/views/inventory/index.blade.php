{{-- resources/views/inventory/index.blade.php --}}

@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    
    {{-- Header & Filter --}}
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center mb-6 gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-800 dark:text-white">📦 Inventory Dashboard</h1>
            <p class="text-gray-600 dark:text-gray-400 mt-2">Stock Overview & Analysis</p>
        </div>
        
        <div class="flex flex-wrap gap-3">
            {{-- Filter Form (Dynamic from DB) --}}
            <select id="filterForm" class="px-4 py-2 border rounded-lg dark:bg-slate-700 dark:text-white dark:border-slate-600 focus:ring-2 focus:ring-blue-500 transition">
                <option value="">All Forms</option>
            </select>
            
            {{-- Filter Type (Dynamic based on Form) --}}
            <select id="filterType" class="px-4 py-2 border rounded-lg dark:bg-slate-700 dark:text-white dark:border-slate-600 focus:ring-2 focus:ring-blue-500 transition">
                <option value="">All Types</option>
            </select>

            {{-- ✅ NEW: Filter Sloc (Dynamic from DB) --}}
            <select id="filterSloc" class="px-4 py-2 border rounded-lg dark:bg-slate-700 dark:text-white dark:border-slate-600 focus:ring-2 focus:ring-blue-500 transition">
                <option value="">All Sloc</option>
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

    {{-- Cards Section --}}
    @include('inventory.partials.cards')

    {{-- Charts Section --}}
    @include('inventory.partials.charts')

</div>

<script>
// ========== INITIALIZE ON PAGE LOAD ==========
document.addEventListener('DOMContentLoaded', function() {
    loadInventoryForms();
    
    setTimeout(function() {
        loadInventoryData();
    }, 100);
});

// ========== LISTEN TO NAVBAR FILTER CHANGES ==========
document.getElementById('yearSelect')?.addEventListener('change', loadInventoryData);
document.getElementById('monthSelect')?.addEventListener('change', loadInventoryData);

// ✅ Form → reload types & slocs, lalu reload data
document.getElementById('filterForm')?.addEventListener('change', function() {
    const selectedForm = this.value;
    const selectedType = '';  // reset type & sloc saat form berubah
    document.getElementById('filterType').value = '';
    document.getElementById('filterSloc').value = '';
    loadTypesByForm(selectedForm);
    loadSlocsByFormType(selectedForm, '');
    loadInventoryData();
});

// ✅ Type → reload slocs, lalu reload data
document.getElementById('filterType')?.addEventListener('change', function() {
    const selectedForm = document.getElementById('filterForm')?.value || '';
    const selectedType = this.value;
    document.getElementById('filterSloc').value = '';
    loadSlocsByFormType(selectedForm, selectedType);
    loadInventoryData();
});

// ✅ Sloc → reload data saja
document.getElementById('filterSloc')?.addEventListener('change', loadInventoryData);

// ========== RESET FILTERS ==========
document.getElementById('resetFilters')?.addEventListener('click', function() {
    document.getElementById('filterForm').value  = '';
    document.getElementById('filterType').value  = '';
    document.getElementById('filterSloc').value  = '';
    loadTypesByForm('');
    loadSlocsByFormType('', '');
    loadInventoryData();
});

// ========== LOAD AVAILABLE FORMS ==========
function loadInventoryForms() {
    console.log('📦 Loading available forms from database...');
    
    fetch('/inventory/forms')
        .then(res => res.json())
        .then(forms => {
            console.log('✅ Forms received:', forms);
            
            const formSelect = document.getElementById('filterForm');
            formSelect.innerHTML = '<option value="">All Forms</option>';
            
            forms.forEach(form => {
                const option = document.createElement('option');
                option.value       = form;
                option.textContent = form;
                formSelect.appendChild(option);
            });
            
            // Load all types & slocs initially
            loadTypesByForm('');
            loadSlocsByFormType('', '');
        })
        .catch(err => console.error('❌ Error loading forms:', err));
}

// ========== LOAD TYPES BY FORM ==========
function loadTypesByForm(formValue) {
    const typeSelect  = document.getElementById('filterType');
    const currentType = typeSelect.value;
    
    fetch(`/inventory/types-by-form?form=${encodeURIComponent(formValue)}`)
        .then(res => res.json())
        .then(types => {
            typeSelect.innerHTML = '<option value="">All Types</option>';
            types.forEach(type => {
                const option = document.createElement('option');
                option.value       = type;
                option.textContent = type;
                if (type === currentType) option.selected = true;
                typeSelect.appendChild(option);
            });
            console.log('✅ Type dropdown updated with', types.length, 'options');
        })
        .catch(err => console.error('❌ Error loading types:', err));
}

// ✅ NEW: LOAD SLOCS BY FORM + TYPE
function loadSlocsByFormType(formValue, typeValue) {
    const slocSelect  = document.getElementById('filterSloc');
    const currentSloc = slocSelect.value;
    
    fetch(`/inventory/slocs?form=${encodeURIComponent(formValue)}&type=${encodeURIComponent(typeValue)}`)
        .then(res => res.json())
        .then(slocs => {
            slocSelect.innerHTML = '<option value="">All Sloc</option>';
            slocs.forEach(sloc => {
                const option = document.createElement('option');
                option.value       = sloc;
                option.textContent = sloc;
                if (sloc === currentSloc) option.selected = true;
                slocSelect.appendChild(option);
            });
            console.log('✅ Sloc dropdown updated with', slocs.length, 'options');
        })
        .catch(err => console.error('❌ Error loading slocs:', err));
}

// ========== LOAD INVENTORY DATA ==========
function loadInventoryData() {
    const year  = document.getElementById('yearSelect')?.value  || new Date().getFullYear();
    const month = document.getElementById('monthSelect')?.value || 0;
    const form  = document.getElementById('filterForm')?.value  || '';
    const type  = document.getElementById('filterType')?.value  || '';
    const sloc  = document.getElementById('filterSloc')?.value  || '';  // ✅ NEW
    
    console.log('📤 Loading inventory data:', { year, month, form, type, sloc });
    
    const chartContainers = document.querySelectorAll('.bg-white.dark\\:bg-slate-800, .bg-gradient-to-br');
    chartContainers.forEach(c => c.style.opacity = '0.6');
    
    fetch(`/inventory/data?year=${year}&month=${month}&form=${encodeURIComponent(form)}&type=${encodeURIComponent(type)}&sloc=${encodeURIComponent(sloc)}`)
        .then(res => {
            if (!res.ok) throw new Error(`HTTP error! status: ${res.status}`);
            return res.json();
        })
        .then(data => {
            console.log('📊 Data received:', data);
            
            if (typeof updateInventoryCards   === 'function') updateInventoryCards(data);
            if (typeof updateInventoryCharts  === 'function') updateInventoryCharts(data);
            
            chartContainers.forEach(c => c.style.opacity = '1');
        })
        .catch(err => {
            console.error('❌ Error loading inventory data:', err);
            chartContainers.forEach(c => c.style.opacity = '1');
        });
}
</script>
@endsection
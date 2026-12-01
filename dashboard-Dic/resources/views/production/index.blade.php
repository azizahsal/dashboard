{{-- resources/views/production/index.blade.php --}}

@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    
    {{-- Header & Filter --}}
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center mb-6 gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-800 dark:text-white">🏭 Production Dashboard</h1>
            <p class="text-gray-600 dark:text-gray-400 mt-2">Production Performance & Analysis</p>
        </div>
        
        <div class="flex flex-wrap gap-3">
            {{-- Filter Factory (Baru) --}}
            <select id="filterFactory" class="px-4 py-2 border rounded-lg dark:bg-slate-700 dark:text-white dark:border-slate-600 focus:ring-2 focus:ring-blue-500 transition">
                <option value="">All Factories</option>
                {{-- Options will be loaded dynamically --}}
            </select>
            
            {{-- Filter Machine Name --}}
            <select id="filterMachine" class="px-4 py-2 border rounded-lg dark:bg-slate-700 dark:text-white dark:border-slate-600 focus:ring-2 focus:ring-blue-500 transition">
                <option value="">All Machines</option>
                {{-- Options will be loaded dynamically --}}
            </select>
            
            {{-- Filter Type --}}
            <select id="filterType" class="px-4 py-2 border rounded-lg dark:bg-slate-700 dark:text-white dark:border-slate-600 focus:ring-2 focus:ring-blue-500 transition">
                <option value="">All Types</option>
                {{-- Options will be loaded dynamically --}}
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
    @include('production.partials.cards')

    {{-- Charts --}}
    @include('production.partials.charts')

    {{-- TABLE (NEW) --}}
    @include('production.partials.table')

</div>

<script>
// ========== INITIALIZE ON PAGE LOAD ==========
document.addEventListener('DOMContentLoaded', function() {
    console.log('✅ Production dashboard loaded');
    loadProductionFilters();
    setTimeout(function() {
        loadProductionData();
    }, 100);
});

// ========== LISTEN TO FILTER CHANGES ==========
document.getElementById('yearSelect')?.addEventListener('change', loadProductionData);
document.getElementById('monthSelect')?.addEventListener('change', loadProductionData);
document.getElementById('filterFactory')?.addEventListener('change', handleFactoryChange);
document.getElementById('filterMachine')?.addEventListener('change', handleMachineChange);
document.getElementById('filterType')?.addEventListener('change', loadProductionData);

// ========== RESET FILTERS ==========
document.getElementById('resetFilters')?.addEventListener('click', function() {
    document.getElementById('filterFactory').value = '';
    document.getElementById('filterMachine').value = '';
    document.getElementById('filterType').value = '';
    loadProductionFilters(); // Reload semua filter options
    loadProductionData();
});

// ========== HANDLE FACTORY CHANGE (FILTER CASCADE) ==========
function handleFactoryChange() {
    const factory = document.getElementById('filterFactory')?.value || '';
    console.log('🏭 Factory changed:', factory);
    
    // Reset machine and type
    document.getElementById('filterMachine').value = '';
    document.getElementById('filterType').value = '';
    
    // Load machines based on factory
    loadMachines(factory);
    
    // Load types based on factory
    loadTypes(factory, '');
    
    // Load data
    loadProductionData();
}

// ========== HANDLE MACHINE CHANGE (FILTER CASCADE) ==========
function handleMachineChange() {
    const factory = document.getElementById('filterFactory')?.value || '';
    const machine = document.getElementById('filterMachine')?.value || '';
    console.log('🔧 Machine changed:', machine);
    
    // Reset type
    document.getElementById('filterType').value = '';
    
    // Load types based on factory and machine
    loadTypes(factory, machine);
    
    // Load data
    loadProductionData();
}

// ========== LOAD FILTER OPTIONS ==========
function loadProductionFilters() {
    // Load Factories
    fetch('/production/factories')
        .then(res => res.json())
        .then(factories => {
            const select = document.getElementById('filterFactory');
            // Clear existing options except first
            select.innerHTML = '<option value="">All Factories</option>';
            factories.forEach(factory => {
                const option = document.createElement('option');
                option.value = factory;
                option.textContent = factory;
                select.appendChild(option);
            });
            console.log('✅ Loaded', factories.length, 'factories');
        })
        .catch(err => console.error('❌ Error loading factories:', err));
    
    // Load all machines initially
    loadMachines('');
    
    // Load all types initially
    loadTypes('', '');
}

// ========== LOAD MACHINES (FILTERED BY FACTORY) ==========
function loadMachines(factory = '') {
    const url = factory ? `/production/machines?factory=${encodeURIComponent(factory)}` : '/production/machines';
    
    fetch(url)
        .then(res => res.json())
        .then(machines => {
            const select = document.getElementById('filterMachine');
            // Clear existing options except first
            select.innerHTML = '<option value="">All Machines</option>';
            machines.forEach(machine => {
                const option = document.createElement('option');
                option.value = machine;
                option.textContent = machine;
                select.appendChild(option);
            });
            console.log('✅ Loaded', machines.length, 'machines for factory:', factory || 'ALL');
        })
        .catch(err => console.error('❌ Error loading machines:', err));
}

// ========== LOAD TYPES (FILTERED BY FACTORY AND MACHINE) ==========
function loadTypes(factory = '', machine = '') {
    let url = '/production/types?';
    if (factory) url += `factory=${encodeURIComponent(factory)}&`;
    if (machine) url += `machine=${encodeURIComponent(machine)}`;
    
    fetch(url)
        .then(res => res.json())
        .then(types => {
            const select = document.getElementById('filterType');
            // Clear existing options except first
            select.innerHTML = '<option value="">All Types</option>';
            types.forEach(type => {
                const option = document.createElement('option');
                option.value = type;
                option.textContent = type;
                select.appendChild(option);
            });
            console.log('✅ Loaded', types.length, 'types for factory:', factory || 'ALL', 'machine:', machine || 'ALL');
        })
        .catch(err => console.error('❌ Error loading types:', err));
}

// ========== LOAD PRODUCTION DATA ==========
function loadProductionData() {
    const year = document.getElementById('yearSelect')?.value || new Date().getFullYear();
    const month = document.getElementById('monthSelect')?.value || 0;
    const factory = document.getElementById('filterFactory')?.value || '';
    const machine = document.getElementById('filterMachine')?.value || '';
    const type = document.getElementById('filterType')?.value || '';
    
    console.log('📤 Loading production data:', { year, month, factory, machine, type });
    
    // Show loading state
    const chartContainers = document.querySelectorAll('.bg-gradient-to-br');
    chartContainers.forEach(container => {
        container.style.opacity = '0.6';
    });
    
    let url = `/production/data?year=${year}&month=${month}`;
    if (factory) url += `&factory=${encodeURIComponent(factory)}`;
    if (machine) url += `&machine=${encodeURIComponent(machine)}`;
    if (type) url += `&type=${encodeURIComponent(type)}`;
    
    fetch(url)
        .then(res => {
            if (!res.ok) throw new Error(`HTTP error! status: ${res.status}`);
            return res.json();
        })
        .then(data => {
            console.log('📊 Production data received:', data);
            
            // Update cards & charts
            if (typeof updateProductionCards === 'function') {
                updateProductionCards(data);
            }
            
            if (typeof updateProductionCharts === 'function') {
                updateProductionCharts(data);
            }
            
            // Update table (NEW)
            if (typeof updateProductionTable === 'function') {
                updateProductionTable(data);
            }
            
            // Remove loading state
            chartContainers.forEach(container => {
                container.style.opacity = '1';
            });
        })
        .catch(err => {
            console.error('❌ Error loading production data:', err);
            chartContainers.forEach(container => {
                container.style.opacity = '1';
            });
            alert('Failed to load production data: ' + err.message);
        });
}
</script>
@endsection
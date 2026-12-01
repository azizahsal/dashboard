<?php
$content = <<<'BLADE'
{{-- resources/views/daily/index.blade.php --}}

@extends('layouts.app')

@section('content')
<div class="h-screen flex flex-col overflow-hidden">

    {{-- Header --}}
    <div class="flex-shrink-0 px-6 py-4 border-b border-gray-200 dark:border-gray-700">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 dark:text-white">📅 Daily Dashboard</h1>
                <p class="text-sm text-gray-600 dark:text-gray-400">Production & Sales Daily Cumulative Trend</p>
            </div>
            <div class="flex gap-3 items-end">
                <div>
                    <label for="formSelect" class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Form</label>
                    <select id="formSelect" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-sm focus:ring-2 focus:ring-indigo-500">
                        <option value="">All Forms</option>
                        @foreach($forms as $form)
                            <option value="{{ $form }}">{{ $form }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="typeSelect" class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Type</label>
                    <select id="typeSelect" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-sm focus:ring-2 focus:ring-indigo-500" disabled>
                        <option value="">All Types</option>
                    </select>
                </div>
                <div>
                    <button id="resetFilters" class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg text-sm font-medium transition-colors duration-200 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        Reset
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Content --}}
    <div class="flex-1 overflow-y-auto px-6 py-4">
        <div class="flex flex-col gap-4">
            <div class="flex-shrink-0">
                @include('daily.partials.cards')
            </div>
            <div>
                @include('daily.partials.charts')
            </div>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Load data awal
    setTimeout(function () {
        loadDailyData();
        loadRmLevelData();
    }, 150);

    // Pasang event listener RM filter setelah DOM ready
    setTimeout(function () {
        var rmType = document.getElementById('rmTypeSelect');
        var rmName = document.getElementById('rmNameSelect');
        var rmReset = document.getElementById('resetRmFilters');

        if (rmType)  rmType.addEventListener('change',  loadRmLevelData);
        if (rmName)  rmName.addEventListener('change',  loadRmLevelData);
        if (rmReset) rmReset.addEventListener('click', function() {
            document.getElementById('rmTypeSelect').value = '';
            document.getElementById('rmNameSelect').value = '';
            loadRmLevelData();
        });
    }, 300);
});

// Navbar year/month
document.getElementById('yearSelect')?.addEventListener('change',  function() { loadDailyData(); loadRmLevelData(); });
document.getElementById('monthSelect')?.addEventListener('change', function() { loadDailyData(); loadRmLevelData(); });

// Daily filters
document.getElementById('formSelect')?.addEventListener('change', function () {
    const form = this.value;
    const typeSelect = document.getElementById('typeSelect');
    if (form) {
        fetch('/daily/types?form=' + form)
            .then(res => res.json())
            .then(types => {
                typeSelect.innerHTML = '<option value="">All Types</option>';
                types.forEach(t => { typeSelect.innerHTML += '<option value="' + t + '">' + t + '</option>'; });
                typeSelect.disabled = false;
            });
    } else {
        typeSelect.innerHTML = '<option value="">All Types</option>';
        typeSelect.disabled  = true;
        typeSelect.value     = '';
    }
    loadDailyData();
});

document.getElementById('typeSelect')?.addEventListener('change', loadDailyData);

document.getElementById('resetFilters')?.addEventListener('click', function () {
    document.getElementById('formSelect').value  = '';
    document.getElementById('typeSelect').value  = '';
    document.getElementById('typeSelect').innerHTML = '<option value="">All Types</option>';
    document.getElementById('typeSelect').disabled  = true;
    loadDailyData();
});

// Load daily data
function loadDailyData() {
    const year  = document.getElementById('yearSelect')?.value  || new Date().getFullYear();
    const month = document.getElementById('monthSelect')?.value || 0;
    const form  = document.getElementById('formSelect')?.value  || '';
    const type  = document.getElementById('typeSelect')?.value  || '';

    let url = '/daily/data?year=' + year + '&month=' + month;
    if (form) url += '&form=' + encodeURIComponent(form);
    if (type) url += '&type=' + encodeURIComponent(type);

    fetch(url)
        .then(res => res.json())
        .then(data => {
            if (typeof updateDailyCards  === 'function') updateDailyCards(data);
            if (typeof updateDailyCharts === 'function') updateDailyCharts(data);
        })
        .catch(err => console.error('Error daily:', err));
}

// Load RM Level data
function loadRmLevelData() {
    const year  = document.getElementById('yearSelect')?.value   || new Date().getFullYear();
    const month = document.getElementById('monthSelect')?.value  || 0;
    const type  = document.getElementById('rmTypeSelect')?.value || '';
    const name  = document.getElementById('rmNameSelect')?.value || '';

    let url = '/rmlevel/data?year=' + year + '&month=' + month;
    if (type) url += '&type=' + encodeURIComponent(type);
    if (name) url += '&name=' + encodeURIComponent(name);

    fetch(url)
        .then(res => res.json())
        .then(data => {
            if (typeof updateRmLevelChart === 'function') updateRmLevelChart(data);
        })
        .catch(err => console.error('Error RM Level:', err));
}
</script>
@endsection
BLADE;

file_put_contents('resources/views/daily/index.blade.php', $content);
echo "OK: index.blade.php rewritten\n";

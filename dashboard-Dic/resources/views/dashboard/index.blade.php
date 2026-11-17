@extends('layouts.app')

@section('title', 'Dashboard Home')

@section('content')

<div class="mb-4">
    <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Dashboard</h1>
    <p class="text-gray-600 dark:text-gray-400">Overview & Key Metrics</p>
</div>

{{-- CARDS --}}
@include('dashboard.partials.cards')

{{-- CHARTS --}}
@include('dashboard.partials.charts')

<script>
function fetchDashboardData() {
    const year = document.getElementById('yearSelect')?.value || new Date().getFullYear();
    const month = document.getElementById('monthSelect')?.value || 0;
    
    console.log('📤 Fetching dashboard data:', { year, month });
    
    fetch(`{{ route('dashboard.data') }}?year=${year}&month=${month}`)
        .then(response => {
            console.log('📥 Response status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('📊 Dashboard data received:', data);
            
            // Update cards
            if (typeof updateDashboardCards === 'function') {
                updateDashboardCards(data);
            } else {
                console.error('❌ updateDashboardCards function not found');
            }
            
            // Update charts
            if (typeof updateDashboardCharts === 'function') {
                updateDashboardCharts(data);
            } else {
                console.error('❌ updateDashboardCharts function not found');
            }
        })
        .catch(error => console.error('❌ Error fetching dashboard data:', error));
}

document.addEventListener('DOMContentLoaded', function() {
    console.log('✅ Dashboard loaded, initializing...');
    
    // Initial load
    fetchDashboardData();
    
    // Listen to filter changes from navbar
    const yearSelect = document.getElementById('yearSelect');
    const monthSelect = document.getElementById('monthSelect');
    
    if (yearSelect) {
        yearSelect.addEventListener('change', function() {
            console.log('📅 Year changed to:', this.value);
            fetchDashboardData();
        });
    } else {
        console.warn('⚠️ yearSelect not found in DOM');
    }
    
    if (monthSelect) {
        monthSelect.addEventListener('change', function() {
            console.log('📅 Month changed to:', this.value);
            fetchDashboardData();
        });
    } else {
        console.warn('⚠️ monthSelect not found in DOM');
    }
});
</script>

@endsection
@extends('layouts.app')

@section('title', 'Expense Dashboard')

@section('content')

<div class="mb-4">
    <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Expense Dashboard</h1>
    <p class="text-gray-600 dark:text-gray-400">Cost Analysis by Department</p>
</div>

{{-- CARDS --}}
@include('expense.partials.cards')

{{-- CHARTS --}}
@include('expense.partials.charts')

<script>
function fetchExpenseData() {
    const year = document.getElementById('yearSelect')?.value || '';
    const month = document.getElementById('monthSelect')?.value || 0;
    
    fetch(`{{ route('expense.data') }}?year=${year}&month=${month}`)
        .then(response => response.json())
        .then(data => {
            if (typeof updateExpenseCards === 'function') {
                updateExpenseCards(data);
            }
            if (typeof updateExpenseCharts === 'function') {
                updateExpenseCharts(data);
            }
        })
        .catch(error => console.error('Error:', error));
}

document.addEventListener('DOMContentLoaded', function() {
    fetchExpenseData();
});
</script>

@endsection
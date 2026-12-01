<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Manufacturing ERP</title>
    <link rel="icon" type="images/png" href="{{ asset('images/logoDIC.png') }}">
    
    {{-- Tailwind CSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    
    {{-- Chart.js CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    
    {{-- Dark Mode Script (Load FIRST) --}}
    <script>
        // Check dark mode preference from localStorage or cookie
        const isDarkMode = localStorage.getItem('darkMode') === 'true' || 
                          document.cookie.includes('dark_mode=1');
        
        if (isDarkMode) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    {{-- Tailwind Config for Dark Mode --}}
    <script>
        tailwind.config = {
            darkMode: 'class', // Enable class-based dark mode
            theme: {
                extend: {}
            }
        }
    </script>
</head>
<body class="bg-gray-100 dark:bg-slate-900 transition-colors duration-200">

    {{-- Navbar --}}
    @include('layouts.navbar')

    {{-- Sidebar --}}
    @include('layouts.sidebar')

    {{-- Main Content --}}
    <main class="lg:ml-64 mt-16 p-6">
        @yield('content')
    </main>

    @include('components.upload-modal')

    {{-- Global Helper Functions --}}
<script>
    // ========== FORMATTING FUNCTIONS ==========
     function formatNumber(num) {
        if (num === null || num === undefined || isNaN(num)) return '0';
        return Math.trunc(Number(num)).toString();
    }

    // function formatCurrency(num) {
    //     if (num === null || num === undefined || isNaN(num)) return 'Rp 0';
    //     return 'Rp ' + Math.trunc(Number(num)).toString();
    // }

    // ========== DARK MODE TOGGLE FUNCTION ==========
    function toggleDarkMode() {
        const html = document.documentElement;
        const isDark = html.classList.contains('dark');
        
        if (isDark) {
            // Switch to LIGHT mode
            html.classList.remove('dark');
            localStorage.setItem('darkMode', 'false');
            document.cookie = 'dark_mode=0; path=/; max-age=31536000';
        } else {
            // Switch to DARK mode
            html.classList.add('dark');
            localStorage.setItem('darkMode', 'true');
            document.cookie = 'dark_mode=1; path=/; max-age=31536000';
        }
    }

    // ========== GLOBAL FILTER FUNCTION ==========
    function applyDashboardFilter() {
        // Trigger function di masing-masing halaman
        if (typeof fetchDashboardData === 'function') fetchDashboardData();
        if (typeof fetchSalesData === 'function') fetchSalesData();
        if (typeof fetchStockData === 'function') fetchStockData();
        if (typeof fetchProductionData === 'function') fetchProductionData();
        if (typeof fetchExpenseData === 'function') fetchExpenseData();
        if (typeof loadInventoryData === 'function') loadInventoryData();
    }

    // ========== AUTO-APPLY FILTER ==========
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('yearSelect')?.addEventListener('change', applyDashboardFilter);
        document.getElementById('monthSelect')?.addEventListener('change', applyDashboardFilter);
    });
</script>

</body>
</html> 
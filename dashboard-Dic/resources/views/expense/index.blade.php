<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expense Monitoring Dashboard - PT DIC Astra Chemicals</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logoDIC.png') }}">

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <script>
        const isDarkMode = localStorage.getItem('darkMode') === 'true' ||
                          document.cookie.includes('dark_mode=1');
        if (isDarkMode) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }

        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {}
            }
        };
    </script>
</head>
<body class="bg-[#f4f6f9] dark:bg-slate-900 text-slate-900 dark:text-slate-100 antialiased transition-colors duration-200">

    {{-- Top Navbar --}}
    <header class="fixed top-0 left-0 right-0 h-16 bg-white dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700 px-6 flex items-center justify-between z-50">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/logo.png') }}" alt="PT DIC Astra Chemicals" class="h-9 object-contain"
                 onerror="this.style.display='none'; document.getElementById('fallbackBrand').classList.remove('hidden');">
            <div id="fallbackBrand" class="hidden flex items-center gap-2">
                <span class="font-black tracking-tighter text-blue-700 text-lg">DIC</span>
                <span class="text-xs font-semibold text-slate-700 dark:text-slate-200">PT DIC Astra Chemicals</span>
            </div>

            <button id="sidebarToggle" type="button" class="lg:hidden p-2 rounded-lg text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

        <div class="flex items-center gap-2.5">
            <form id="expenseFilterForm" method="GET" action="{{ route('expense.index') }}" class="flex items-center gap-2">
                <select name="year" onchange="this.form.submit()"
                        class="h-9 px-3 rounded-lg bg-white dark:bg-slate-700 border border-slate-300 dark:border-slate-600 text-xs font-semibold text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @foreach($years as $yr)
                        <option value="{{ $yr }}" {{ (int) $year === (int) $yr ? 'selected' : '' }}>{{ $yr }}</option>
                    @endforeach
                </select>

                <select name="month" onchange="this.form.submit()"
                        class="h-9 px-3 rounded-lg bg-white dark:bg-slate-700 border border-slate-300 dark:border-slate-600 text-xs font-semibold text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @foreach($months as $mNum => $mName)
                        <option value="{{ $mNum }}" {{ (int) $month === (int) $mNum ? 'selected' : '' }}>{{ $mName }}</option>
                    @endforeach
                </select>

                <input type="hidden" id="factoryInput" name="factory" value="{{ $factory }}">
                <input type="hidden" id="classInput" name="class" value="{{ $classFilter }}">
                <input type="hidden" id="typeInput" name="type" value="{{ $typeFilter }}">
            </form>

            @if(Route::has('admin.role-access'))
                <a href="{{ route('admin.role-access') }}"
                   class="h-9 px-4 rounded-lg bg-purple-600 hover:bg-purple-700 text-white text-xs font-semibold transition inline-flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <span class="hidden md:inline">Role Access</span>
                </a>
            @endif

            <button id="darkToggle" type="button"
                    class="h-9 px-3.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold transition inline-flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                </svg>
                <span class="hidden md:inline">Dark</span>
            </button>

            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit"
                        class="h-9 px-4 rounded-lg bg-red-600 hover:bg-red-700 text-white text-xs font-semibold transition inline-flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span class="hidden md:inline">Logout</span>
                </button>
            </form>
        </div>
    </header>

    @include('layouts.sidebar')

    {{-- Main Content --}}
    <main class="lg:ml-64 pt-20 pb-8 px-6 space-y-5">

        @unless($excelFileFound)
            <div class="p-3.5 rounded-xl bg-amber-50 dark:bg-amber-950/40 border border-amber-300 dark:border-amber-700 text-xs text-amber-900 dark:text-amber-200">
                File sumber Excel tidak ditemukan atau tidak dapat dibaca di <span class="font-semibold">{{ $excelFilePath }}</span>. Pastikan file tersedia dan memiliki izin baca untuk web server.
            </div>
        @endunless

        {{-- Page Title & Filter Bar --}}
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-extrabold tracking-tight text-slate-900 dark:text-white uppercase">
                    EXPENSE MONITORING DASHBOARD
                </h1>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                    DAC | Finance Planning &amp; Budgeting | Actual vs Budget &amp; Forecast
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <select onchange="applyExtraFilter('factoryInput', this.value)"
                        class="h-9 px-3 rounded-lg bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 text-xs font-medium text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @foreach($factories as $fac)
                        <option value="{{ $fac }}" {{ $factory === $fac ? 'selected' : '' }}>{{ $fac }}</option>
                    @endforeach
                </select>

                <select onchange="applyExtraFilter('classInput', this.value)"
                        class="h-9 px-3 rounded-lg bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 text-xs font-medium text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @foreach($classes as $cls)
                        <option value="{{ $cls }}" {{ $classFilter === $cls ? 'selected' : '' }}>{{ $cls }}</option>
                    @endforeach
                </select>

                <select onchange="applyExtraFilter('typeInput', this.value)"
                        class="h-9 px-3 rounded-lg bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 text-xs font-medium text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @foreach($types as $tp)
                        <option value="{{ $tp }}" {{ $typeFilter === $tp ? 'selected' : '' }}>{{ $tp }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        @php
            $formatShortRp = function (float $val): string {
                $abs = abs($val);
                $sign = $val < 0 ? '-' : '';
                if ($abs >= 1_000_000_000) {
                    return $sign . 'Rp ' . number_format($abs / 1_000_000_000, 2, ',', '.') . ' B';
                }
                if ($abs >= 1_000_000) {
                    return $sign . 'Rp ' . number_format($abs / 1_000_000, 1, ',', '.') . ' M';
                }
                return $sign . 'Rp ' . number_format($abs, 0, ',', '.');
            };

            $formatTableNum = function (float $val): string {
                $abs = abs($val);
                $sign = $val < 0 ? '-' : '';
                if ($abs >= 1_000_000_000) {
                    return $sign . number_format($abs / 1_000_000_000, 2, ',', '.');
                }
                if ($abs >= 1_000_000) {
                    return $sign . number_format($abs / 1_000_000, 2, ',', '.');
                }
                return $sign . number_format($abs, 2, ',', '.');
            };
        @endphp

        {{-- 3 Top KPI Cards --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
            <div class="bg-white dark:bg-slate-800 rounded-xl border border-emerald-400/80 dark:border-emerald-500/50 p-5 shadow-sm">
                <div class="flex items-center gap-2.5">
                    <span class="w-7 h-7 rounded-md bg-amber-100 text-amber-700 flex items-center justify-center text-xs font-extrabold">$</span>
                    <span class="text-[11px] font-bold tracking-wider uppercase text-slate-600 dark:text-slate-300">
                        YTD EXPENSE
                    </span>
                </div>

                <div class="mt-3 text-2xl font-extrabold text-slate-900 dark:text-white tabular-nums">
                    {{ $formatShortRp($ytdActual) }}
                </div>

                <div class="mt-3 flex items-center justify-between gap-2 text-xs">
                    <span class="text-slate-500 dark:text-slate-400 tabular-nums">
                        Budget {{ $formatShortRp($ytdBudget) }}
                    </span>
                    <span class="px-2 py-0.5 rounded font-bold tabular-nums {{ $ytdDiffPct <= 0 ? 'bg-emerald-50 text-emerald-600 dark:bg-emerald-950/50 dark:text-emerald-400' : 'bg-rose-50 text-rose-600 dark:bg-rose-950/50 dark:text-rose-400' }}">
                        {{ $ytdDiffPct <= 0 ? '▼' : '▲' }} {{ abs($ytdDiffPct) }}%
                    </span>
                </div>

                <div class="mt-2.5 flex items-center gap-3">
                    <div class="flex-1 h-2 bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden">
                        <div class="h-full bg-emerald-500 rounded-full" style="width: {{ min(100, max(0, $ytdRatioPct)) }}%"></div>
                    </div>
                    <span class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 tabular-nums shrink-0">
                        {{ number_format($ytdRatioPct, 1) }}%
                    </span>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-xl border border-emerald-400/80 dark:border-emerald-500/50 p-5 shadow-sm">
                <div class="flex items-center gap-2.5">
                    <span class="w-7 h-7 rounded-md bg-indigo-100 text-indigo-700 flex items-center justify-center text-xs font-extrabold">📅</span>
                    <span class="text-[11px] font-bold tracking-wider uppercase text-slate-600 dark:text-slate-300">
                        MTD EXPENSE ({{ $mtdMonthLabel }})
                    </span>
                </div>

                <div class="mt-3 text-2xl font-extrabold text-slate-900 dark:text-white tabular-nums">
                    {{ $formatShortRp($mtdActual) }}
                </div>

                <div class="mt-3 flex items-center justify-between gap-2 text-xs">
                    <span class="text-slate-500 dark:text-slate-400 tabular-nums">
                        Budget {{ $formatShortRp($mtdBudget) }}
                    </span>
                    <span class="px-2 py-0.5 rounded font-bold tabular-nums {{ $mtdDiffPct <= 0 ? 'bg-emerald-50 text-emerald-600 dark:bg-emerald-950/50 dark:text-emerald-400' : 'bg-rose-50 text-rose-600 dark:bg-rose-950/50 dark:text-rose-400' }}">
                        {{ $mtdDiffPct <= 0 ? '▼' : '▲' }} {{ abs($mtdDiffPct) }}%
                    </span>
                </div>

                <div class="mt-2.5 flex items-center gap-3">
                    <div class="flex-1 h-2 bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden">
                        <div class="h-full bg-emerald-500 rounded-full" style="width: {{ min(100, max(0, $mtdRatioPct)) }}%"></div>
                    </div>
                    <span class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 tabular-nums shrink-0">
                        {{ number_format($mtdRatioPct, 1) }}%
                    </span>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-xl border border-emerald-400/80 dark:border-emerald-500/50 p-5 shadow-sm">
                <div class="flex items-center gap-2.5">
                    <span class="w-7 h-7 rounded-md bg-emerald-100 text-emerald-700 flex items-center justify-center text-xs font-extrabold">%</span>
                    <span class="text-[11px] font-bold tracking-wider uppercase text-slate-600 dark:text-slate-300">
                        EXPENSE / SALES
                    </span>
                </div>

                @if($hasSalesData)
                    <div class="mt-3 text-2xl font-extrabold text-slate-900 dark:text-white tabular-nums">
                        {{ number_format($expenseSalesPct, 1) }}%
                    </div>

                    <div class="mt-3 flex items-center justify-between gap-2 text-xs">
                        <span class="text-slate-500 dark:text-slate-400 tabular-nums">
                            Budget {{ number_format($budgetSalesPct, 1) }}%
                        </span>
                        <span class="px-2 py-0.5 rounded font-bold tabular-nums {{ $salesDiffPts <= 0 ? 'bg-emerald-50 text-emerald-600 dark:bg-emerald-950/50 dark:text-emerald-400' : 'bg-rose-50 text-rose-600 dark:bg-rose-950/50 dark:text-rose-400' }}">
                            {{ $salesDiffPts <= 0 ? '▼' : '▲' }} {{ abs($salesDiffPts) }} ppt
                        </span>
                    </div>

                    <div class="mt-2.5 flex items-center gap-3">
                        <div class="flex-1 h-2 bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden">
                            <div class="h-full bg-emerald-500 rounded-full" style="width: {{ min(100, max(0, $salesRatioPct)) }}%"></div>
                        </div>
                        <span class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 tabular-nums shrink-0">
                            {{ number_format($salesRatioPct, 1) }}%
                        </span>
                    </div>
                @else
                    <div class="mt-3 text-2xl font-extrabold text-slate-900 dark:text-white tabular-nums">—</div>
                    <div class="mt-3 flex items-center justify-between gap-2 text-xs">
                        <span class="text-slate-500 dark:text-slate-400">Sales data not available</span>
                        <span class="px-2 py-0.5 rounded font-bold bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300">0.0%</span>
                    </div>
                    <div class="mt-2.5 flex items-center gap-3">
                        <div class="flex-1 h-2 bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden">
                            <div class="h-full bg-emerald-500 rounded-full" style="width: 0%"></div>
                        </div>
                        <span class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 tabular-nums shrink-0">0.0%</span>
                    </div>
                @endif
            </div>
        </div>

        {{-- Monthly Actual vs Budget & Forecast --}}
        <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-5 shadow-sm">
            <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-800 dark:text-slate-100 mb-3">
                MONTHLY ACTUAL VS BUDGET &amp; FORECAST
            </h2>
            <div class="h-72">
                <canvas id="chartMonthly"></canvas>
            </div>
        </div>

        {{-- YTD vs Budget --}}
        <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-5 shadow-sm">
            <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-800 dark:text-slate-100 mb-3">
                YTD VS BUDGET
            </h2>
            <div class="h-72">
                <canvas id="chartYtd"></canvas>
            </div>
        </div>

        {{-- 2 Top 10 Tables --}}
        <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">
            <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-5 shadow-sm">
                <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-800 dark:text-slate-100 mb-3">
                    TOP 10 EXPENSE ACCOUNTS BY YTD ACTUAL
                </h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs border-collapse">
                        <thead>
                            <tr class="bg-[#163a5f] text-white text-left">
                                <th class="py-2.5 px-3 font-semibold">Account</th>
                                <th class="py-2.5 px-3 font-semibold text-right">YTD Actual (IDR B)</th>
                                <th class="py-2.5 px-3 font-semibold text-right">Full Year Budget (IDR B)</th>
                                <th class="py-2.5 px-3 font-semibold text-right">% of Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                            @forelse($topAccounts as $row)
                                <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/40">
                                    <td class="py-2 px-3 font-medium text-slate-800 dark:text-slate-200">{{ $row['account'] }}</td>
                                    <td class="py-2 px-3 text-right tabular-nums">
                                        <div class="inline-flex items-center justify-end gap-2 w-28">
                                            <div class="w-16 h-3 bg-sky-100 dark:bg-slate-700 rounded-sm overflow-hidden">
                                                <div class="h-full bg-sky-400" style="width: {{ $row['bar_width'] }}%"></div>
                                            </div>
                                            <span class="font-semibold text-slate-900 dark:text-white">{{ $formatTableNum($row['actual']) }}</span>
                                        </div>
                                    </td>
                                    <td class="py-2 px-3 text-right tabular-nums text-slate-700 dark:text-slate-300">
                                        {{ $formatTableNum($row['budget']) }}
                                    </td>
                                    <td class="py-2 px-3 text-right tabular-nums font-bold text-slate-900 dark:text-white">
                                        {{ number_format($row['pct_total'], 1, ',', '.') }}%
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-6 text-center text-slate-400">No expense account data</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-5 shadow-sm">
                <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-800 dark:text-slate-100 mb-3">
                    TOP 10 UNFAVORABLE VS BUDGET (YTD)
                </h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs border-collapse">
                        <thead>
                            <tr class="bg-[#6d8a74] text-white text-left">
                                <th class="py-2.5 px-3 font-semibold">Account</th>
                                <th class="py-2.5 px-3 font-semibold text-right">YTD Actual (IDR B)</th>
                                <th class="py-2.5 px-3 font-semibold text-right">YTD Budget (IDR B)</th>
                                <th class="py-2.5 px-3 font-semibold text-right">Variance (IDR B)</th>
                                <th class="py-2.5 px-3 font-semibold text-right">Budget Utilization</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                            @forelse($topUnfavorable as $row)
                                <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/40">
                                    <td class="py-2 px-3 font-medium text-slate-800 dark:text-slate-200">{{ $row['account'] }}</td>
                                    <td class="py-2 px-3 text-right tabular-nums text-slate-800 dark:text-slate-200">
                                        {{ $formatTableNum($row['actual']) }}
                                    </td>
                                    <td class="py-2 px-3 text-right tabular-nums text-slate-700 dark:text-slate-300">
                                        {{ $formatTableNum($row['budget']) }}
                                    </td>
                                    <td class="py-2 px-3 text-right tabular-nums">
                                        <div class="inline-flex items-center justify-end gap-2 w-24">
                                            <div class="w-12 h-3 bg-rose-100 dark:bg-slate-700 rounded-sm overflow-hidden">
                                                <div class="h-full bg-rose-500" style="width: {{ $row['var_width'] }}%"></div>
                                            </div>
                                            <span class="font-bold {{ $row['variance'] > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-emerald-600 dark:text-emerald-400' }}">
                                                {{ $formatTableNum($row['variance']) }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="py-2 px-3 text-right tabular-nums font-bold text-slate-900 dark:text-white">
                                        {{ $row['util_pct'] >= 999 ? 'N/A' : number_format($row['util_pct'], 1, ',', '.') . '%' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-6 text-center text-slate-400">No variance data</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- 3 Bottom Diagrams Grid --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
            <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-5 shadow-sm">
                <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-800 dark:text-slate-100 text-center mb-4">
                    EXPENSE CONTRIBUTION BY ACCOUNT
                </h2>
                <div class="flex items-center gap-4">
                    <div class="w-40 h-40 shrink-0">
                        <canvas id="chartAccount"></canvas>
                    </div>
                    <div class="flex-1 max-h-44 overflow-y-auto space-y-2 text-[11px] pr-1">
                        @forelse($byAccount as $idx => $acc)
                            @php
                                $palette = ['#3b82f6', '#f97316', '#9ca3af', '#eab308', '#22c55e', '#7e22ce', '#06b6d4', '#ec4899'];
                                $dotColor = $palette[$idx % count($palette)];
                            @endphp
                            <div class="flex items-start gap-2">
                                <span class="w-2.5 h-2.5 rounded-full mt-1 shrink-0" style="background-color: {{ $dotColor }}"></span>
                                <div class="min-w-0 flex-1">
                                    <div class="font-semibold text-slate-800 dark:text-slate-200 truncate">{{ $acc['label'] }}</div>
                                    <div class="text-slate-500 dark:text-slate-400 tabular-nums">
                                        {{ $formatShortRp($acc['amount']) }} ({{ number_format($acc['pct'], 1, ',', '.') }}%)
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-slate-400 text-center py-6">No account data</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-5 shadow-sm">
                <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-800 dark:text-slate-100 text-center mb-4">
                    BUDGET ALLOCATION BY CLASS (SOLID / LIQUID)
                </h2>
                <div class="flex items-center gap-4">
                    <div class="relative w-40 h-40 shrink-0 flex items-center justify-center">
                        <canvas id="chartClass"></canvas>
                        <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center text-center px-2">
                            <span class="text-xs font-extrabold text-slate-900 dark:text-white tabular-nums">
                                {{ $formatShortRp($totalClassBudget) }}
                            </span>
                            <span class="text-[9px] font-semibold text-slate-500 dark:text-slate-400">Total Budget</span>
                        </div>
                    </div>
                    <div class="flex-1 space-y-3 text-xs">
                        @forelse($byClass as $clsItem)
                            <div class="flex items-start gap-2.5">
                                <span class="w-2.5 h-2.5 rounded-full mt-1 shrink-0 {{ strtolower($clsItem['label']) === 'liquid' ? 'bg-sky-400' : 'bg-blue-800' }}"></span>
                                <div>
                                    <div class="font-bold text-slate-800 dark:text-slate-200">{{ $clsItem['label'] }}</div>
                                    <div class="text-[11px] text-slate-500 dark:text-slate-400 tabular-nums">
                                        {{ $formatShortRp($clsItem['amount']) }}
                                    </div>
                                    <div class="text-[11px] text-slate-500 dark:text-slate-400 tabular-nums">
                                        ({{ number_format($clsItem['pct'], 1, ',', '.') }}%)
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-slate-400 text-center py-6">No class data</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-5 shadow-sm">
                <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-800 dark:text-slate-100 text-center mb-4">
                    EXPENSE BY TYPE
                </h2>
                <div class="flex items-center gap-4">
                    <div class="relative w-40 h-40 shrink-0 flex items-center justify-center">
                        <canvas id="chartType"></canvas>
                        <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center text-center px-2">
                            <span class="text-xs font-extrabold text-slate-900 dark:text-white tabular-nums">
                                {{ $formatShortRp($totalTypeExpense) }}
                            </span>
                            <span class="text-[9px] font-semibold text-slate-500 dark:text-slate-400">Total Expense</span>
                        </div>
                    </div>
                    <div class="flex-1 space-y-3 text-xs">
                        @forelse($byType as $tpItem)
                            <div class="flex items-start gap-2.5">
                                <span class="w-2.5 h-2.5 rounded-full mt-1 shrink-0 {{ strtolower($tpItem['label']) === 'variable' ? 'bg-emerald-300' : 'bg-emerald-800' }}"></span>
                                <div>
                                    <div class="font-bold text-slate-800 dark:text-slate-200">{{ $tpItem['label'] }}</div>
                                    <div class="text-[11px] text-slate-500 dark:text-slate-400 tabular-nums">
                                        {{ $formatShortRp($tpItem['amount']) }}
                                    </div>
                                    <div class="text-[11px] text-slate-500 dark:text-slate-400 tabular-nums">
                                        ({{ number_format($tpItem['pct'], 1, ',', '.') }}%)
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-slate-400 text-center py-6">No type data</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

    </main>

    <script>
        document.getElementById('darkToggle').onclick = function () {
            document.documentElement.classList.toggle('dark');
            localStorage.setItem('darkMode', document.documentElement.classList.contains('dark'));
        };

        document.getElementById('sidebarToggle')?.addEventListener('click', function () {
            const sb = document.getElementById('sidebar');
            sb?.classList.toggle('translate-x-0');
            sb?.classList.toggle('-translate-x-full');
        });

        function applyExtraFilter(inputId, val) {
            const input = document.getElementById(inputId);
            const form = document.getElementById('expenseFilterForm');
            if (input && form) {
                input.value = val;
                form.submit();
            }
        }

        const shortMonths = @json($shortMonths);
        const monthlyActual = @json($monthlyActual);
        const monthlyBudget = @json($monthlyBudget);
        const monthlyForecast = @json($monthlyForecast);

        const ytdCumActual = @json($ytdCumActual);
        const ytdCumBudget = @json($ytdCumBudget);
        const ytdCumForecast = @json($ytdCumForecast);

        const byAccount = @json($byAccount);
        const byClass = @json($byClass);
        const byType = @json($byType);

        const formatAxisRp = (v) => {
            const abs = Math.abs(v);
            const sign = v < 0 ? '-' : '';
            if (abs >= 1_000_000_000) return sign + 'Rp ' + (abs / 1_000_000_000).toFixed(2).replace('.', ',') + ' B';
            if (abs >= 1_000_000) return sign + 'Rp ' + (abs / 1_000_000).toFixed(0) + ' M';
            return sign + 'Rp ' + abs.toLocaleString('id-ID');
        };

        if (document.getElementById('chartMonthly')) {
            new Chart(document.getElementById('chartMonthly'), {
                type: 'bar',
                data: {
                    labels: shortMonths,
                    datasets: [
                        { label: 'Budget', data: monthlyBudget, backgroundColor: '#94a3b8', borderRadius: 2 },
                        { label: 'Actual', data: monthlyActual, backgroundColor: '#2563eb', borderRadius: 2 },
                        { label: 'Forecast', data: monthlyForecast, backgroundColor: '#f59e0b', borderRadius: 2 }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom', labels: { boxWidth: 22, font: { size: 11 } } },
                        tooltip: {
                            callbacks: { label: (ctx) => `${ctx.dataset.label}: ${formatAxisRp(ctx.parsed.y ?? 0)}` }
                        }
                    },
                    scales: {
                        y: { beginAtZero: true, ticks: { callback: (val) => formatAxisRp(val), font: { size: 10 } } },
                        x: { ticks: { font: { size: 11 } } }
                    }
                }
            });
        }

        if (document.getElementById('chartYtd')) {
            new Chart(document.getElementById('chartYtd'), {
                type: 'bar',
                data: {
                    labels: shortMonths,
                    datasets: [
                        { type: 'bar', label: 'Actual', data: ytdCumActual, backgroundColor: '#2563eb', borderRadius: 3, order: 3 },
                        { type: 'line', label: 'Budget', data: ytdCumBudget, borderColor: '#94a3b8', backgroundColor: '#94a3b8', borderWidth: 2, pointRadius: 3, tension: 0.1, order: 1 },
                        { type: 'line', label: 'Forecast', data: ytdCumForecast, borderColor: '#64748b', backgroundColor: '#64748b', borderWidth: 2, borderDash: [5, 5], pointRadius: 3, tension: 0.1, order: 2 }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom', labels: { boxWidth: 22, font: { size: 11 } } },
                        tooltip: {
                            callbacks: { label: (ctx) => ctx.parsed.y !== null ? `${ctx.dataset.label}: ${formatAxisRp(ctx.parsed.y)}` : '' }
                        }
                    },
                    scales: {
                        y: { beginAtZero: true, ticks: { callback: (val) => formatAxisRp(val), font: { size: 10 } } },
                        x: { ticks: { font: { size: 11 } } }
                    }
                }
            });
        }

        if (document.getElementById('chartAccount')) {
            const palette = ['#3b82f6', '#f97316', '#9ca3af', '#eab308', '#22c55e', '#7e22ce', '#06b6d4', '#ec4899'];
            new Chart(document.getElementById('chartAccount'), {
                type: 'pie',
                data: {
                    labels: byAccount.map(i => i.label),
                    datasets: [{ data: byAccount.map(i => i.amount), backgroundColor: byAccount.map((_, idx) => palette[idx % palette.length]), borderWidth: 1 }]
                },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
            });
        }

        if (document.getElementById('chartClass')) {
            new Chart(document.getElementById('chartClass'), {
                type: 'doughnut',
                data: {
                    labels: byClass.map(i => i.label),
                    datasets: [{ data: byClass.map(i => i.amount), backgroundColor: byClass.map(i => i.label.toLowerCase() === 'liquid' ? '#60a5fa' : '#1e40af'), borderWidth: 1 }]
                },
                options: { cutout: '65%', responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
            });
        }

        if (document.getElementById('chartType')) {
            new Chart(document.getElementById('chartType'), {
                type: 'doughnut',
                data: {
                    labels: byType.map(i => i.label),
                    datasets: [{ data: byType.map(i => i.amount), backgroundColor: byType.map(i => i.label.toLowerCase() === 'variable' ? '#6ee7b7' : '#065f46'), borderWidth: 1 }]
                },
                options: { cutout: '65%', responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
            });
        }
    </script>
</body>
</html>
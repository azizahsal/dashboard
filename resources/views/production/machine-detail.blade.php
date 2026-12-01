@extends('layouts.app')

@section('title', 'Machine Detail')

@section('content')
<div class="space-y-5">
    {{-- Header & Factory Filter --}}
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="text-gray-500 dark:text-gray-400 text-lg">⚙</span>
                <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white tracking-tight">Machine Detail</h1>
            </div>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Achievement per Machine</p>
        </div>

        <select id="factorySelect" onchange="reloadMachineDetail()"
                class="h-9 px-3.5 text-xs font-medium bg-white dark:bg-slate-800 text-gray-800 dark:text-gray-200 border border-gray-300 dark:border-slate-600 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500">
            @foreach($factories as $fac)
                <option value="{{ $fac }}" {{ $factory === $fac ? 'selected' : '' }}>{{ $fac }}</option>
            @endforeach
        </select>
    </div>

    {{-- 4 KPI Cards --}}
    <div id="machineKpiGrid" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="rounded-xl px-5 py-4 text-white bg-gradient-to-r from-[#2563eb] to-[#3b82f6] shadow-sm flex items-start justify-between">
            <div>
                <div class="text-xs font-medium text-blue-100">Total Machine</div>
                <div id="kpiTotalMachine" class="text-2xl font-extrabold mt-2 tabular-nums">
                    {{ number_format($summary['total_machine']) }}
                </div>
            </div>
            <div class="w-9 h-9 rounded-lg bg-white/15 flex items-center justify-center text-white/90">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l7-4 7 4v14M9 10h1m4 0h1m-6 4h1m4 0h1"/>
                </svg>
            </div>
        </div>

        <div class="rounded-xl px-5 py-4 text-white bg-gradient-to-r from-[#7c3aed] to-[#8b5cf6] shadow-sm flex items-start justify-between">
            <div>
                <div class="text-xs font-medium text-purple-100">Total Production Planning</div>
                <div id="kpiTotalPlan" class="text-2xl font-extrabold mt-2 tabular-nums">
                    {{ number_format($summary['total_plan']) }}
                </div>
            </div>
            <div class="w-9 h-9 rounded-lg bg-white/15 flex items-center justify-center text-white/90">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 19h16M7 16V8m5 8V5m5 11v-5"/>
                </svg>
            </div>
        </div>

        <div class="rounded-xl px-5 py-4 text-white bg-gradient-to-r from-[#ea580c] to-[#f97316] shadow-sm flex items-start justify-between">
            <div>
                <div class="text-xs font-medium text-orange-100">Total Production Result</div>
                <div id="kpiTotalActual" class="text-2xl font-extrabold mt-2 tabular-nums">
                    {{ number_format($summary['total_actual']) }}
                </div>
            </div>
            <div class="w-9 h-9 rounded-lg bg-white/15 flex items-center justify-center text-white/90">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5 2a8 8 0 11-16 0 8 8 0 0116 0z"/>
                </svg>
            </div>
        </div>

        <div class="rounded-xl px-5 py-4 text-white bg-gradient-to-r from-[#dc2626] to-[#ef4444] shadow-sm flex items-start justify-between">
            <div>
                <div class="text-xs font-medium text-red-100">Persen Total</div>
                <div id="kpiPersenTotal" class="text-2xl font-extrabold mt-2 tabular-nums">
                    {{ $summary['persen_total'] }}%
                </div>
            </div>
            <div class="w-9 h-9 rounded-lg bg-white/15 flex items-center justify-center text-white/90">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 17l6-6 4 4 8-8M17 7h4v4"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- Machine Cards Grid (5 Columns) --}}
    <div id="machineCardsContainer">
        @if(count($machines) > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-5 gap-4">
                @foreach($machines as $m)
                    @php
                        $st = $m['status'];
                        if ($st === 'on_target') {
                            $cardClass = 'bg-[#071f16] border-emerald-500/50';
                            $badgeClass = 'bg-emerald-500/20 text-emerald-300 border-emerald-500/40';
                            $pctClass = 'text-emerald-400';
                            $barClass = 'bg-emerald-400';
                        } elseif ($st === 'warning') {
                            $cardClass = 'bg-[#1c1917] border-amber-500/50';
                            $badgeClass = 'bg-amber-400/20 text-amber-300 border-amber-400/40';
                            $pctClass = 'text-amber-400';
                            $barClass = 'bg-amber-400';
                        } else {
                            $cardClass = 'bg-[#1c1317] border-rose-500/45';
                            $badgeClass = 'bg-rose-500/20 text-rose-300 border-rose-500/40';
                            $pctClass = 'text-rose-400';
                            $barClass = 'bg-rose-500';
                        }
                    @endphp

                    <div class="rounded-xl p-4 border {{ $cardClass }} text-white flex flex-col justify-between min-h-[162px] shadow-sm">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-bold tracking-wide truncate">{{ $m['name'] }}</span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-extrabold uppercase tracking-wider border shrink-0 {{ $badgeClass }}">
                                {{ $m['badge_text'] }}
                            </span>
                        </div>

                        <div class="text-center my-3">
                            <div class="text-2xl font-extrabold tabular-nums leading-tight {{ $pctClass }}">
                                {{ $m['formatted_ratio'] }}
                            </div>
                            <div class="text-[10px] font-semibold tracking-widest text-slate-400 uppercase mt-0.5">
                                RUNNING RATIO
                            </div>

                            <div class="w-full h-1.5 bg-white/10 rounded-full overflow-hidden mt-3">
                                <div class="h-full {{ $barClass }} rounded-full" style="width: {{ $m['bar_width'] }}%"></div>
                            </div>
                        </div>

                        <div class="text-center text-[11px] font-semibold text-slate-300 tabular-nums pt-0.5">
                            {{ number_format($m['actual']) }} / {{ number_format($m['plan']) }}
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white dark:bg-slate-800 border border-gray-200 dark:border-slate-700 rounded-xl p-8 text-center text-xs text-gray-500 dark:text-gray-400">
                Tidak ada data mesin pada `tb_production` untuk periode/filter yang dipilih.
            </div>
        @endif
    </div>
</div>

<script>
function reloadMachineDetail() {
    const year = document.getElementById('yearSelect')?.value ?? '{{ $year }}';
    const month = document.getElementById('monthSelect')?.value ?? '{{ $month }}';
    const factory = document.getElementById('factorySelect')?.value ?? '{{ $factory }}';

    const params = new URLSearchParams({ year, month, factory });
    window.location.href = "{{ route('production.machine-detail') }}?" + params.toString();
}

// Terhubung ke applyDashboardFilter() dari layout utama saat yearSelect/monthSelect berubah
function fetchProductionData() {
    reloadMachineDetail();
}

document.addEventListener('DOMContentLoaded', function() {
    const yearEl = document.getElementById('yearSelect');
    const monthEl = document.getElementById('monthSelect');
    if (yearEl && '{{ request('year') }}') yearEl.value = '{{ request('year') }}';
    if (monthEl && '{{ request('month') }}') monthEl.value = '{{ request('month') }}';
});
</script>
@endsection
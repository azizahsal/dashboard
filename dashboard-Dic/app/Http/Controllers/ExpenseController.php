<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    private array $shortMonths = [
        1 => 'Jan',
        2 => 'Feb',
        3 => 'Mar',
        4 => 'Apr',
        5 => 'Mei',
        6 => 'Jun',
        7 => 'Jul',
        8 => 'Agu',
        9 => 'Sep',
        10 => 'Okt',
        11 => 'Nov',
        12 => 'Des',
    ];

    private array $fullMonths = [
        0 => 'All Months',
        1 => 'January',
        2 => 'February',
        3 => 'March',
        4 => 'April',
        5 => 'May',
        6 => 'June',
        7 => 'July',
        8 => 'August',
        9 => 'September',
        10 => 'October',
        11 => 'November',
        12 => 'December',
    ];

    public function index(Request $request): View
    {
        return view('expense.index', $this->buildPayload($request));
    }

    public function getData(Request $request): JsonResponse
    {
        return response()->json($this->buildPayload($request));
    }

    private function normalizeClass(?string $rawClass): string
    {
        $val = strtolower(trim((string) $rawClass));
        if ($val === '' || $val === 'all class' || $val === 'all') {
            return 'Solid';
        }
        if (str_contains($val, 'liquid')) {
            return 'Liquid';
        }
        if (str_contains($val, 'solid')) {
            return 'Solid';
        }
        return ucfirst(trim((string) $rawClass));
    }

    private function normalizeType(?string $rawType): string
    {
        $val = strtolower(trim((string) $rawType));
        if ($val === '' || $val === 'all types' || $val === 'all') {
            return 'Fixed';
        }
        if (str_contains($val, 'var')) {
            return 'Variable';
        }
        if (str_contains($val, 'fix')) {
            return 'Fixed';
        }
        return ucfirst(trim((string) $rawType));
    }

    private function resolveAvailableYears(): array
    {
        return Cache::remember('expense:available_years', now()->addMinutes(30), function () {
            $years = [];

            try {
                $expanseYears = DB::table('tb_expanse')
                    ->selectRaw('DISTINCT YEAR(`date`) as yr')
                    ->whereNotNull('date')
                    ->pluck('yr')
                    ->toArray();

                foreach ($expanseYears as $y) {
                    if ((int) $y > 0) {
                        $years[] = (int) $y;
                    }
                }
            } catch (\Throwable $e) {
                Log::warning('ExpenseController resolveAvailableYears tb_expanse error: ' . $e->getMessage());
            }

            try {
                $budgetYears = DB::table('tb_expense_budget')
                    ->select('year')
                    ->distinct()
                    ->whereNotNull('year')
                    ->pluck('year')
                    ->toArray();

                foreach ($budgetYears as $y) {
                    if ((int) $y > 0) {
                        $years[] = (int) $y;
                    }
                }
            } catch (\Throwable $e) {
                Log::warning('ExpenseController resolveAvailableYears tb_expense_budget error: ' . $e->getMessage());
            }

            $years = array_values(array_unique($years));
            sort($years);

            return !empty($years) ? $years : [2024, 2025, 2026, 2027];
        });
    }

    private function resolveAvailableClasses(): array
    {
        $classes = ['Solid', 'Liquid'];

        try {
            $dbClasses = DB::table('tb_expense_budget')
                ->select('class')
                ->distinct()
                ->whereNotNull('class')
                ->where('class', '!=', '')
                ->pluck('class')
                ->toArray();

            foreach ($dbClasses as $cls) {
                $norm = $this->normalizeClass($cls);
                if (!in_array($norm, $classes, true)) {
                    $classes[] = $norm;
                }
            }
        } catch (\Throwable $e) {
            Log::warning('ExpenseController resolveAvailableClasses error: ' . $e->getMessage());
        }

        return array_values(array_unique(array_merge(['All Class'], $classes)));
    }

    private function resolveAvailableTypes(): array
    {
        $types = ['Fixed', 'Variable'];

        try {
            $dbTypes = DB::table('tb_expense_budget')
                ->select('expense_type')
                ->distinct()
                ->whereNotNull('expense_type')
                ->where('expense_type', '!=', '')
                ->pluck('expense_type')
                ->toArray();

            foreach ($dbTypes as $tp) {
                $norm = $this->normalizeType($tp);
                if (!in_array($norm, $types, true)) {
                    $types[] = $norm;
                }
            }
        } catch (\Throwable $e) {
            Log::warning('ExpenseController resolveAvailableTypes error: ' . $e->getMessage());
        }

        return array_values(array_unique(array_merge(['All Types'], $types)));
    }

    private function buildPayload(Request $request): array
    {
        $years = $this->resolveAvailableYears();
        $defaultYear = !empty($years) ? (int) end($years) : (int) now()->year;

        $year = (int) $request->input('year', $defaultYear);
        $month = (int) $request->input('month', (int) now()->month);
        $classFilter = (string) $request->input('class', 'All Class');
        $typeFilter = (string) $request->input('type', 'All Types');

        $cacheKey = sprintf(
            'expense:data:%d:%d:%s:%s',
            $year,
            $month,
            md5(strtolower(trim($classFilter))),
            md5(strtolower(trim($typeFilter)))
        );

        return Cache::remember($cacheKey, now()->addMinutes(60), function () use ($year, $month, $classFilter, $typeFilter, $years) {
            $classes = $this->resolveAvailableClasses();
            $types = $this->resolveAvailableTypes();

            $monthlyActual = array_fill(1, 12, 0.0);
            $monthlyBudget = array_fill(1, 12, 0.0);
            $monthlyForecast = array_fill(1, 12, 0.0);

            $accountYtdActual = [];
            $accountYtdBudget = [];
            $classBudgetMap = ['Solid' => 0.0, 'Liquid' => 0.0];
            $typeExpenseMap = ['Fixed' => 0.0, 'Variable' => 0.0];

            $hasBudgetRows = false;
            $ytdCutoff = $month > 0 ? $month : 12;

            // 1. ACTUAL EXPENSE dari tb_expanse (berdasarkan YEAR(`date`) & MONTH(`date`))
            try {
                $expanseRows = DB::table('tb_expanse')
                    ->selectRaw("
                        MONTH(`date`) as mth,
                        COALESCE(NULLIF(TRIM(cost_elmt_name), ''), NULLIF(TRIM(cost_center_name), ''), NULLIF(TRIM(cost_elmt), ''), 'Others') as acc_name,
                        COALESCE(SUM(`value`), 0) as total_val
                    ")
                    ->whereYear('date', $year)
                    ->whereNotNull('date')
                    ->groupByRaw("MONTH(`date`), acc_name")
                    ->get();

                foreach ($expanseRows as $row) {
                    $mth = (int) ($row->mth ?? 0);
                    $accName = trim((string) ($row->acc_name ?? '')) ?: 'Others';
                    $val = (float) ($row->total_val ?? 0.0);

                    if ($mth >= 1 && $mth <= 12) {
                        $monthlyActual[$mth] += $val;
                    }

                    if ($mth >= 1 && $mth <= $ytdCutoff) {
                        $accountYtdActual[$accName] = ($accountYtdActual[$accName] ?? 0.0) + $val;
                    }
                }
            } catch (\Throwable $e) {
                Log::error('ExpenseController tb_expanse query error: ' . $e->getMessage());
            }

            // 2. BUDGET & FORECAST EXPENSE dari tb_expense_budget
            try {
                $budgetRows = DB::table('tb_expense_budget')
                    ->selectRaw("
                        month as mth,
                        source,
                        expense_type,
                        COALESCE(NULLIF(TRIM(account_name), ''), NULLIF(TRIM(account_code), ''), 'Others') as acc_name,
                        class as cls_name,
                        COALESCE(SUM(amount_idr), 0) as total_amt
                    ")
                    ->where('year', $year)
                    ->when($classFilter !== '' && $classFilter !== 'All Class', function ($q) use ($classFilter) {
                        return $q->whereRaw('LOWER(TRIM(COALESCE(class, ""))) = ?', [strtolower(trim($classFilter))]);
                    })
                    ->when($typeFilter !== '' && $typeFilter !== 'All Types', function ($q) use ($typeFilter) {
                        return $q->whereRaw('LOWER(TRIM(COALESCE(expense_type, ""))) = ?', [strtolower(trim($typeFilter))]);
                    })
                    ->groupBy('month', 'source', 'expense_type', 'acc_name', 'class')
                    ->get();

                foreach ($budgetRows as $row) {
                    $hasBudgetRows = true;
                    $mth = (int) ($row->mth ?? 0);
                    $source = strtolower(trim((string) ($row->source ?? 'budget')));
                    $accName = trim((string) ($row->acc_name ?? '')) ?: 'Others';
                    $normClass = $this->normalizeClass($row->cls_name ?? null);
                    $normType = $this->normalizeType($row->expense_type ?? null);
                    $amt = (float) ($row->total_amt ?? 0.0);

                    if ($mth >= 1 && $mth <= 12) {
                        if ($source === 'forecast') {
                            $monthlyForecast[$mth] += $amt;
                        } else {
                            $monthlyBudget[$mth] += $amt;
                        }
                    }

                    if ($mth >= 1 && $mth <= $ytdCutoff && $source !== 'forecast') {
                        $accountYtdBudget[$accName] = ($accountYtdBudget[$accName] ?? 0.0) + $amt;
                        $classBudgetMap[$normClass] = ($classBudgetMap[$normClass] ?? 0.0) + $amt;
                    }

                    if ($mth >= 1 && $mth <= $ytdCutoff) {
                        $typeExpenseMap[$normType] = ($typeExpenseMap[$normType] ?? 0.0) + $amt;
                    }
                }
            } catch (\Throwable $e) {
                Log::error('ExpenseController tb_expense_budget query error: ' . $e->getMessage());
            }

            // Jika tb_expense_budget belum terisi untuk tahun tersebut, fallback estimasi 1.04x dari actual
            if (!$hasBudgetRows) {
                for ($m = 1; $m <= 12; $m++) {
                    $monthlyBudget[$m] = round($monthlyActual[$m] * 1.04, 2);
                }
                foreach ($accountYtdActual as $acc => $val) {
                    $accountYtdBudget[$acc] = round($val * 1.04, 2);
                }
                $totalActualYtdTemp = array_sum(array_slice($monthlyActual, 0, $ytdCutoff, true));
                $classBudgetMap['Solid'] = round($totalActualYtdTemp * 1.04, 2);
                $typeExpenseMap['Fixed'] = round($totalActualYtdTemp * 1.04, 2);
            }

            // Jika seluruh account actual kosong, isi breakdown dari account budget agar tabel/chart tetap konsisten
            if (empty($accountYtdActual) && !empty($accountYtdBudget)) {
                foreach ($accountYtdBudget as $accName => $budVal) {
                    $accountYtdActual[$accName] = 0.0;
                }
            }

            // Jika seluruh typeExpenseMap bernilai 0, isi dari actual YTD agar pie/breakdown tidak kosong
            if (array_sum($typeExpenseMap) == 0.0 && array_sum(array_slice($monthlyActual, 0, $ytdCutoff, true)) > 0) {
                $typeExpenseMap['Fixed'] = round(array_sum(array_slice($monthlyActual, 0, $ytdCutoff, true)), 2);
            }

            // 3. SALES YTD dari tb_sales untuk rasio Expense vs Sales
            $totalSalesFromDb = 0.0;
            try {
                $totalSalesFromDb = (float) DB::table('tb_sales')
                    ->where('Year', $year)
                    ->when($month > 0, function ($q) use ($month) {
                        return $q->where('Month', '<=', $month);
                    })
                    ->sum('Sls_Amnt');
            } catch (\Throwable $e) {
                Log::warning('ExpenseController tb_sales ratio query error: ' . $e->getMessage());
            }

            $mtdMonth = $month > 0 ? $month : (int) now()->month;

            $ytdActual = 0.0;
            $ytdBudget = 0.0;
            for ($m = 1; $m <= $ytdCutoff; $m++) {
                $ytdActual += (float) ($monthlyActual[$m] ?? 0.0);
                $ytdBudget += (float) ($monthlyBudget[$m] ?? 0.0);
            }

            $mtdActual = (float) ($monthlyActual[$mtdMonth] ?? 0.0);
            $mtdBudget = (float) ($monthlyBudget[$mtdMonth] ?? 0.0);

            $ytdDiffPct = $ytdBudget != 0.0 ? round((($ytdActual - $ytdBudget) / $ytdBudget) * 100, 1) : 0.0;
            $ytdRatioPct = $ytdBudget != 0.0 ? round(($ytdActual / $ytdBudget) * 100, 1) : 0.0;

            $mtdDiffPct = $mtdBudget != 0.0 ? round((($mtdActual - $mtdBudget) / $mtdBudget) * 100, 1) : 0.0;
            $mtdRatioPct = $mtdBudget != 0.0 ? round(($mtdActual / $mtdBudget) * 100, 1) : 0.0;

            $hasSalesData = $totalSalesFromDb > 0;
            $expenseSalesPct = $hasSalesData ? round(($ytdActual / $totalSalesFromDb) * 100, 1) : 0.0;
            $budgetSalesPct = $hasSalesData ? round(($ytdBudget / $totalSalesFromDb) * 100, 1) : 0.0;
            $salesDiffPts = round($expenseSalesPct - $budgetSalesPct, 1);
            $salesRatioPct = $budgetSalesPct > 0 ? round(($expenseSalesPct / $budgetSalesPct) * 100, 1) : 0.0;

            $ytdCumActual = [];
            $ytdCumBudget = [];
            $ytdCumForecast = [];
            $runAct = 0.0;
            $runBud = 0.0;
            $runFc = 0.0;
            $hasForecast = array_sum($monthlyForecast) > 0;

            for ($m = 1; $m <= 12; $m++) {
                $runAct += (float) ($monthlyActual[$m] ?? 0.0);
                $runBud += (float) ($monthlyBudget[$m] ?? 0.0);
                $runFc += (float) ($monthlyForecast[$m] ?? 0.0);

                $ytdCumActual[] = round($runAct, 2);
                $ytdCumBudget[] = round($runBud, 2);
                $ytdCumForecast[] = $hasForecast ? round($runFc, 2) : null;
            }

            arsort($accountYtdActual);
            $top5AccountActual = array_slice($accountYtdActual, 0, 5, true);
            $maxAccActual = !empty($top5AccountActual) ? max($top5AccountActual) : 1.0;
            $topAccounts = [];
            foreach ($top5AccountActual as $accName => $actVal) {
                $topAccounts[] = [
                    'account' => $accName,
                    'actual' => (float) $actVal,
                    'budget' => (float) ($accountYtdBudget[$accName] ?? 0.0),
                    'pct_total' => $ytdActual != 0.0 ? round(($actVal / $ytdActual) * 100, 1) : 0.0,
                    'bar_width' => $maxAccActual > 0 ? min(100, max(0, round(($actVal / $maxAccActual) * 100, 1))) : 0.0,
                ];
            }

            $unfavorableList = [];
            $allAccounts = array_unique(array_merge(array_keys($accountYtdActual), array_keys($accountYtdBudget)));
            foreach ($allAccounts as $accName) {
                $actVal = (float) ($accountYtdActual[$accName] ?? 0.0);
                $budVal = (float) ($accountYtdBudget[$accName] ?? 0.0);
                $variance = $actVal - $budVal;
                $utilPct = $budVal != 0.0 ? round(($actVal / $budVal) * 100, 1) : ($actVal > 0 ? 999.9 : 0.0);
                $unfavorableList[] = [
                    'account' => $accName,
                    'actual' => $actVal,
                    'budget' => $budVal,
                    'variance' => $variance,
                    'util_pct' => $utilPct,
                ];
            }

            usort($unfavorableList, fn($a, $b) => $b['variance'] <=> $a['variance']);
            $topUnfavorable = array_slice($unfavorableList, 0, 10);
            $maxVar = 1.0;
            foreach ($topUnfavorable as $item) {
                if (abs($item['variance']) > $maxVar) {
                    $maxVar = abs($item['variance']);
                }
            }
            foreach ($topUnfavorable as &$item) {
                $item['var_width'] = $item['variance'] > 0 ? min(100, round(($item['variance'] / $maxVar) * 100, 1)) : 0.0;
            }
            unset($item);

            $totalClassBudget = array_sum($classBudgetMap);
            $totalTypeExpense = array_sum($typeExpenseMap);

            return [
                'year' => $year,
                'month' => $month,
                'classFilter' => $classFilter,
                'typeFilter' => $typeFilter,
                'years' => $years,
                'months' => $this->fullMonths,
                'shortMonths' => array_values($this->shortMonths),
                'mtdMonthLabel' => strtoupper($this->shortMonths[$mtdMonth] ?? 'DES'),
                'classes' => $classes,
                'types' => $types,

                'ytdActual' => $ytdActual,
                'ytdBudget' => $ytdBudget,
                'ytdDiffPct' => $ytdDiffPct,
                'ytdRatioPct' => $ytdRatioPct,

                'mtdActual' => $mtdActual,
                'mtdBudget' => $mtdBudget,
                'mtdDiffPct' => $mtdDiffPct,
                'mtdRatioPct' => $mtdRatioPct,

                'hasSalesData' => $hasSalesData,
                'expenseSalesPct' => $expenseSalesPct,
                'budgetSalesPct' => $budgetSalesPct,
                'salesDiffPts' => $salesDiffPts,
                'salesRatioPct' => $salesRatioPct,

                'monthlyActual' => array_map(fn($v) => round((float) $v, 2), array_values($monthlyActual)),
                'monthlyBudget' => array_map(fn($v) => round((float) $v, 2), array_values($monthlyBudget)),
                'monthlyForecast' => array_map(fn($v) => round((float) $v, 2), array_values($monthlyForecast)),

                'ytdCumActual' => $ytdCumActual,
                'ytdCumBudget' => $ytdCumBudget,
                'ytdCumForecast' => $ytdCumForecast,

                'topAccounts' => $topAccounts,
                'topUnfavorable' => $topUnfavorable,

                'byAccount' => $this->formatBreakdown($top5AccountActual, $ytdActual),
                'byClass' => $this->formatBreakdown($classBudgetMap, $totalClassBudget),
                'totalClassBudget' => $totalClassBudget,
                'byType' => $this->formatBreakdown($typeExpenseMap, $totalTypeExpense),
                'totalTypeExpense' => $totalTypeExpense,
            ];
        });
    }

    private function formatBreakdown(array $map, float $total): array
    {
        $items = [];
        foreach ($map as $label => $amount) {
            $amt = (float) $amount;
            $pct = $total > 0 ? round(($amt / $total) * 100, 1) : 0.0;
            $items[] = [
                'label' => (string) $label,
                'amount' => $amt,
                'pct' => $pct,
            ];
        }
        return $items;
    }
}
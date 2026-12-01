<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $year  = date('Y');
        $month = date('m');

        $dashboardData = $this->getDashboardData($year, $month);

        return view('dashboard.index', compact('dashboardData'));
    }

    public function getData(Request $request)
    {
        $year  = $request->query('year');
        $month = $request->query('month', 0);

        $dashboardData = $this->getDashboardData($year, $month);

        return response()->json($dashboardData);
    }

    private function getDashboardData($year, $month)
    {
        $cacheKey = "dashboard:data:{$year}:{$month}";

        return $this->rememberLocked($cacheKey, 60, function () use ($year, $month) {
            return $this->buildDashboardData($year, $month);
        });
    }

    private function buildDashboardData($year, $month)
    {
        $currentMonth = date('m');

        // ================= SALES DATA (1 query instead of 3) =================

        $salesTotals = DB::table('tb_sales')
            ->selectRaw('
                COALESCE(SUM(Sls_Qty), 0) as qty,
                COALESCE(SUM(Sls_Amnt), 0) as amount,
                COALESCE(SUM(Sls_GM), 0) as gm
            ')
            ->when($year, fn($q) => $q->where('Year', $year))
            ->when($month && $month != 0, fn($q) => $q->where('Month', $month))
            ->first();

        $quantity     = (int) $salesTotals->qty;
        $amount       = (float) $salesTotals->amount;
        $grossMargin  = (float) $salesTotals->gm;
        $avgGmPercent = $amount > 0 ? ($grossMargin / $amount) * 100 : 0;

        // ================= BUDGET DATA (1 query instead of 3) =================

        $budgetTotals = DB::table('tb_budget')
            ->selectRaw('
                COALESCE(SUM(Bud_Qty), 0) as qty,
                COALESCE(SUM(Bud_Amnt), 0) as amount,
                COALESCE(SUM(Bud_GM), 0) as gm
            ')
            ->where('Year', $year)
            ->when($month && $month != 0, fn($q) => $q->where('Month', $month), fn($q) => $q->where('Month', '<=', $currentMonth))
            ->first();

        $budgetQuantity    = (int) round($budgetTotals->qty, 0);
        $budgetAmount      = round($budgetTotals->amount, 0);
        $budgetGrossMargin = round($budgetTotals->gm, 0);

        // ================= REMAIN ORDER DATA =================

        $remainDetails = DB::table('tb_remain')
            ->where('Year', $year)
            ->when($month && $month != 0, fn($q) => $q->where('Month', $month))
            ->select([
                'PODate',
                'DateDlv',
                'PONumber',
                'CustomerName',
                'ProductName',
                DB::raw('COALESCE(RemainQty, 0) as RemainQty'),
                DB::raw('COALESCE(RemainAmount, 0) as RemainAmount'),
                DB::raw('COALESCE(RemainGM, 0) as RemainGM'),
            ])
            ->orderByRaw('PODate IS NULL, PODate DESC')
            ->get();

        // ================= CALCULATE PERCENTAGES =================

        $qtyPercent    = $budgetQuantity    > 0 ? round(($quantity    / $budgetQuantity)    * 100, 1) : 0;
        $amountPercent = $budgetAmount      > 0 ? round(($amount      / $budgetAmount)      * 100, 1) : 0;
        $gmPercent     = $budgetGrossMargin > 0 ? round(($grossMargin / $budgetGrossMargin) * 100, 1) : 0;

        // ================= CHARTS DATA =================

        // 1. TOP 5 CUSTOMER WINNER & LOSER
        $customerData = $this->getCustomerWinnerLoser($year, $month);

        // 2. SALES PERFORMANCE (MONTHLY) — 2 GROUP BY queries instead of 24
        [$salesPerformanceLabels, $salesPerformanceBudget, $salesPerformanceSales] =
            $this->getSalesPerformanceByMonth($year);

        // 3. Inventory Summary
        $inventoryMonth = $month ?: $currentMonth;

        $inventoryByForm = DB::table('tb_monthlystock')
            ->selectRaw('Form, Unit, SUM(StockQty) as qty, SUM(StockValue) as amt')
            ->where('Year', $year)
            ->where('Month', $inventoryMonth)
            ->groupBy('Form', 'Unit')
            ->get();

        $inventorySummary = [
            'Raw Material' => ['qty' => 0, 'amt' => 0],
            'FG Solid'     => ['qty' => 0, 'amt' => 0],
            'FG Liquid'    => ['qty' => 0, 'amt' => 0],
            'Base'         => ['qty' => 0, 'amt' => 0],
            'Spare Part'   => ['qty' => 0, 'amt' => 0],
            'Packaging'    => ['qty' => 0, 'amt' => 0],
            'Solar'        => ['qty' => 0, 'amt' => 0],
        ];

        $totalStockPCS = 0;
        $totalStockLTR = 0;
        $totalStockKGM = 0;

        foreach ($inventoryByForm as $item) {
            $form = strtolower(trim($item->Form ?? ''));
            $unit = strtoupper(trim($item->Unit ?? ''));
            $qty  = floatval($item->qty);
            $amt  = floatval($item->amt);

            if (in_array($unit, ['PCS', 'PC', 'PIECES']))          $totalStockPCS += $qty;
            elseif (in_array($unit, ['L', 'LITER', 'LTR']))        $totalStockLTR += $qty;
            elseif (in_array($unit, ['KG', 'KILOGRAM', 'KGM']))    $totalStockKGM += $qty;

            if (strpos($form, 'raw') !== false || strpos($form, 'rm') !== false) {
                $inventorySummary['Raw Material']['qty'] += $qty;
                $inventorySummary['Raw Material']['amt'] += $amt;
            } elseif (strpos($form, 'fg') !== false && strpos($form, 'solid') !== false) {
                $inventorySummary['FG Solid']['qty'] += $qty;
                $inventorySummary['FG Solid']['amt'] += $amt;
            } elseif (strpos($form, 'fg') !== false && strpos($form, 'liquid') !== false) {
                $inventorySummary['FG Liquid']['qty'] += $qty;
                $inventorySummary['FG Liquid']['amt'] += $amt;
            } elseif (strpos($form, 'base') !== false) {
                $inventorySummary['Base']['qty'] += $qty;
                $inventorySummary['Base']['amt'] += $amt;
            } elseif (strpos($form, 'spare') !== false || strpos($form, 'sp') !== false) {
                $inventorySummary['Spare Part']['qty'] += $qty;
                $inventorySummary['Spare Part']['amt'] += $amt;
            } elseif (strpos($form, 'packaging') !== false || strpos($form, 'pack') !== false) {
                $inventorySummary['Packaging']['qty'] += $qty;
                $inventorySummary['Packaging']['amt'] += $amt;
            } elseif (strpos($form, 'solar') !== false || strpos($form, 'sol') !== false) {
                $inventorySummary['Solar']['qty'] += $qty;
                $inventorySummary['Solar']['amt'] += $amt;
            }
        }

        $inventoryLabels  = [];
        $inventoryQtyData = [];
        $inventoryAmtData = [];

        foreach ($inventorySummary as $label => $data) {
            $inventoryLabels[]  = $label;
            $inventoryQtyData[] = $data['qty'];
            $inventoryAmtData[] = $data['amt'];
        }

        // 4. PRODUCTION TARGET VS RESULT — 1 GROUP BY query instead of 24
        $productionTargetVsResult = $this->getProductionTargetVsResultByMonth($year);

        // 5. LOW GM SALES
        $lowGmSales = $this->getLowGmSales($year, $month);

        // ================= RETURN DATA =================

        return [
            'cards' => [
                'quantity' => [
                    'sales'   => $quantity,
                    'budget'  => $budgetQuantity,
                    'percent' => $qtyPercent,
                ],
                'amount' => [
                    'sales'   => $amount,
                    'budget'  => $budgetAmount,
                    'percent' => $amountPercent,
                ],
                'gross_margin' => [
                    'sales'       => $grossMargin,
                    'budget'      => $budgetGrossMargin,
                    'percent'     => $gmPercent,
                    'avg_percent' => round($avgGmPercent ?? 0, 2),
                ],
            ],
            'remain_details' => $remainDetails,
            'charts' => [
                'customer_performance'      => $customerData,
                'sales_performance'         => [
                    'labels' => $salesPerformanceLabels,
                    'budget' => $salesPerformanceBudget,
                    'sales'  => $salesPerformanceSales,
                ],
                'inventory' => [
                    'labels'    => $inventoryLabels,
                    'qty'       => $inventoryQtyData,
                    'amt'       => $inventoryAmtData,
                    'total_pcs' => $totalStockPCS,
                    'total_l'   => $totalStockLTR,
                    'total_kgm' => $totalStockKGM,
                ],
                'production_target_vs_result' => $productionTargetVsResult,
                'low_gm_sales'                => $lowGmSales,
            ],
        ];
    }

    private function getSalesPerformanceByMonth($year)
    {
        $labels = [];
        for ($i = 1; $i <= 12; $i++) {
            $labels[] = date('M', mktime(0, 0, 0, $i, 1));
        }

        $budgetByMonth = DB::table('tb_budget')
            ->selectRaw('Month, SUM(Bud_amnt) as total')
            ->where('Year', $year)
            ->groupBy('Month')
            ->pluck('total', 'Month');

        $salesByMonth = DB::table('tb_sales')
            ->selectRaw('Month, SUM(Sls_Amnt) as total')
            ->where('Year', $year)
            ->groupBy('Month')
            ->pluck('total', 'Month');

        $budget = [];
        $sales  = [];
        for ($i = 1; $i <= 12; $i++) {
            $budget[] = floatval($budgetByMonth[$i] ?? 0);
            $sales[]  = floatval($salesByMonth[$i] ?? 0);
        }

        return [$labels, $budget, $sales];
    }

    private function getProductionTargetVsResultByMonth($year)
    {
        $rows = DB::table('tb_production')
            ->selectRaw('MONTH(ScheduleDate) as month, SUM(TargetQty) as target, SUM(ResultQty) as result')
            ->whereBetween('ScheduleDate', ["{$year}-01-01", "{$year}-12-31"])
            ->groupBy(DB::raw('MONTH(ScheduleDate)'))
            ->get()
            ->keyBy('month');

        $result = [];
        for ($i = 1; $i <= 12; $i++) {
            $row = $rows->get($i);
            $result[$i] = [
                'target' => $row ? floatval($row->target) : 0,
                'result' => $row ? floatval($row->result) : 0,
            ];
        }

        return $result;
    }

    private function getCustomerWinnerLoser($year, $month)
    {
        $currentMonth  = date('m');
        $selectedMonth = $month ?: $currentMonth;

        $budgetSalesData = DB::select("
            SELECT
                Year, Month, CustomerName,
                SUM(CASE WHEN source = 'budget' THEN amount ELSE 0 END) as Budget,
                SUM(CASE WHEN source = 'sales'  THEN amount ELSE 0 END) as Sales,
                SUM(CASE WHEN source = 'sales'  THEN amount ELSE 0 END) -
                SUM(CASE WHEN source = 'budget' THEN amount ELSE 0 END) as Dif
            FROM (
                SELECT Year, Month, CustomerName, Bud_Amnt as amount, 'budget' as source
                FROM tb_budget WHERE Year = ? AND Month = ?
                UNION ALL
                SELECT Year, Month, CustomerName, Sls_Amnt as amount, 'sales' as source
                FROM tb_sales WHERE Year = ? AND Month = ?
            ) combined
            GROUP BY Year, Month, CustomerName
            HAVING SUM(CASE WHEN source = 'budget' THEN amount ELSE 0 END) > 0
        ", [$year, $selectedMonth, $year, $selectedMonth]);

        $collection = collect($budgetSalesData);
        $winners    = $collection->sortByDesc('Dif')->take(5)->values();
        $losers     = $collection->sortBy('Dif')->take(5)->values();

        $map = fn($item) => [
            'customer_name' => $item->CustomerName,
            'actual'        => floatval($item->Sales),
            'budget'        => floatval($item->Budget),
            'variance'      => floatval($item->Dif),
            'achievement'   => floatval($item->Dif),
        ];

        return [
            'winners' => $winners->map($map)->toArray(),
            'losers'  => $losers->map($map)->toArray(),
        ];
    }

    private function getLowGmSales($year, $month)
    {
        $currentMonth  = date('m');
        $selectedMonth = $month ?: $currentMonth;

        return DB::table('tb_sales')
            ->where('Year', $year)
            ->where('Month', $selectedMonth)
            ->where('Sls_GM_percent', '<', 5)
            ->orderBy('Sls_GM_percent', 'asc')
            ->limit(50)
            ->get(['CustomerName', 'ProductName', 'Sls_Qty', 'Sls_Amnt', 'Sls_GM', 'Sls_GM_percent'])
            ->map(fn($item) => [
                'customer_name' => $item->CustomerName    ?? 'N/A',
                'product_name'  => $item->ProductName     ?? 'N/A',
                'qty'           => floatval($item->Sls_Qty        ?? 0),
                'amount'        => floatval($item->Sls_Amnt       ?? 0),
                'gm'            => floatval($item->Sls_GM         ?? 0),
                'gm_percent'    => floatval($item->Sls_GM_percent ?? 0),
            ])
            ->toArray();
    }
}

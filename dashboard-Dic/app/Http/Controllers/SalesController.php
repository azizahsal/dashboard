<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SalesController extends Controller
{
    public function index()
    {
        $classes = DB::table('tb_sales')
            ->select('Class')
            ->distinct()
            ->whereNotNull('Class')
            ->where('Class', '!=', '')
            ->orderBy('Class')
            ->pluck('Class');
        
        $categories = DB::table('tb_sales')
            ->select('Category')
            ->distinct()
            ->whereNotNull('Category')
            ->where('Category', '!=', '')
            ->orderBy('Category')
            ->pluck('Category');
        
        $years = DB::table('tb_sales')
            ->select('Year')
            ->distinct()
            ->whereNotNull('Year')
            ->orderByDesc('Year')
            ->pluck('Year');
        
        return view('sales.index', compact('classes', 'categories', 'years'));
    }

    public function getData(Request $request)
    {
        $latestYear = $this->rememberLocked('sales:latest_year', 60, function () {
            return DB::table('tb_sales')->selectRaw('MAX(Year) as max_year')->value('max_year');
        });

        if (!$latestYear) {
            $latestYear = date('Y');
        }

        $year = $request->query('year', $latestYear);
        $month = $request->query('month', 0);
        $class = $request->query('class', '');
        $category = $request->query('category', '');

        try {
            $cacheKey = "sales:data:{$year}:{$month}:{$class}:{$category}";
            $salesData = $this->rememberLocked($cacheKey, 60, function () use ($year, $month, $class, $category) {
                return $this->getSalesData($year, $month, $class, $category);
            });
            return response()->json($salesData);
        } catch (\Exception $e) {
            Log::error('Sales getData error:', [
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile()
            ]);
            
            return response()->json([
                'error' => true,
                'message' => $e->getMessage(),
                'cards' => [
                    'budget_qty' => 0,
                    'budget_amount' => 0,
                    'budget_gm' => 0,
                    'budget_gm_percent' => 0,
                    'sales_qty' => 0,
                    'sales_amount' => 0,
                    'sales_gm' => 0,
                    'sales_gm_percent' => 0,
                    'onhand_qty' => 0,
                    'onhand_amount' => 0,
                    'onhand_gm' => 0,
                    'onhand_gm_percent' => 0,
                ],
                'charts' => [
                    'budget_vs_actual' => [
                        'labels' => [],
                        'budget' => [],
                        'actual' => [],
                        'periodLabel' => '',
                    ],
                    'category' => [
                        'labels' => [],
                        'data' => [],
                        'total' => 0,
                    ],
                ],
                'remain_details' => [],
            ], 500);
        }
    }

    private function getSalesData($year, $month, $class, $category)
    {
        // ================= CARDS =================
        
        // BUDGET DATA
        $budgetData = DB::table('tb_budget')
            ->selectRaw('
                COALESCE(SUM(Bud_Qty), 0) as total_qty,
                COALESCE(SUM(Bud_amnt), 0) as total_amount,
                COALESCE(SUM(Bud_GM), 0) as total_gm
            ')
            ->where('Year', $year)
            ->when($month && $month != '0' && $month != 0, function($q) use ($month) {
                return $q->where('Month', $month);
            })
            ->when($class && $class != '', function($q) use ($class) {
                return $q->where('Class', $class);
            })
            ->when($category && $category != '', function($q) use ($category) {
                return $q->where('Category', $category);
            })
            ->first();
        
        $budgetQty = $budgetData->total_qty ?? 0;
        $budgetAmount = $budgetData->total_amount ?? 0;
        $budgetGM = $budgetData->total_gm ?? 0;
        $budgetGMPercent = $budgetAmount > 0 ? ($budgetGM / $budgetAmount) * 100 : 0;

        // SALES DATA
        $salesData = DB::table('tb_sales')
            ->selectRaw('
                COALESCE(SUM(Sls_Qty), 0) as total_qty,
                COALESCE(SUM(Sls_Amnt), 0) as total_amount,
                COALESCE(SUM(Sls_GM), 0) as total_gm
            ')
            ->where('Year', $year)
            ->when($month && $month != '0' && $month != 0, function($q) use ($month) {
                return $q->where('Month', $month);
            })
            ->when($class && $class != '', function($q) use ($class) {
                return $q->where('Class', $class);
            })
            ->when($category && $category != '', function($q) use ($category) {
                return $q->where('Category', $category);
            })
            ->first();
        
        $salesQty = $salesData->total_qty ?? 0;
        $salesAmount = $salesData->total_amount ?? 0;
        $salesGM = $salesData->total_gm ?? 0;
        $salesGMPercent = $salesAmount > 0 ? ($salesGM / $salesAmount) * 100 : 0;

        // ✅ REMAIN ORDER DATA
        $remainData = DB::table('tb_remain')
            ->selectRaw('
                COALESCE(SUM(RemainQty), 0) as total_qty,
                COALESCE(SUM(RemainAmount), 0) as total_amount,
                COALESCE(SUM(RemainGM), 0) as total_gm
            ')
            ->where('Year', $year)
            ->when($month && $month != '0' && $month != 0, function($q) use ($month) {
                return $q->where('Month', $month);
            })
            ->when($class && $class != '', function($q) use ($class) {
                return $q->where('Class', $class);
            })
            ->when($category && $category != '', function($q) use ($category) {
                return $q->where('Category', $category);
            })
            ->first();
        
        $remainQty = $remainData->total_qty ?? 0;
        $remainAmount = $remainData->total_amount ?? 0;
        $remainGM = $remainData->total_gm ?? 0;

        // ✅ ON HAND CALCULATION (Sales + Remain)
        $onHandQty = $salesQty + $remainQty;
        $onHandAmount = $salesAmount + $remainAmount;
        $onHandGM = $salesGM + $remainGM;
        $onHandGMPercent = $onHandAmount > 0 ? ($onHandGM / $onHandAmount) * 100 : 0;

        // ================= CHARTS =================

        // 1. Budget vs Actual by Class (OVERLAP BAR)
        $currentMonth = date('m');
        $selectedMonth = $month ?: $currentMonth;

        $actualSales = DB::table('tb_sales')
            ->selectRaw('Class, SUM(Sls_Amnt) as total')
            ->where('Year', $year)
            ->where('Month', $selectedMonth)
            ->when($category && $category != '', function($q) use ($category) {
                return $q->where('Category', $category);
            })
            ->groupBy('Class')
            ->pluck('total', 'Class');

        $budgetSales = DB::table('tb_budget')
            ->selectRaw('Class, SUM(Bud_Amnt) as total')
            ->where('Year', $year)
            ->where('Month', $selectedMonth)
            ->when($category && $category != '', function($q) use ($category) {
                return $q->where('Category', $category);
            })
            ->groupBy('Class')
            ->pluck('total', 'Class');

        $allClasses = array_unique(array_merge(
            $actualSales->keys()->toArray(), 
            $budgetSales->keys()->toArray()
        ));

        $bvaLabels = [];
        $bvaActual = [];
        $bvaBudget = [];

        foreach ($allClasses as $cls) {
            $bvaLabels[] = $cls;
            $bvaActual[] = floatval($actualSales[$cls] ?? 0);
            $bvaBudget[] = floatval($budgetSales[$cls] ?? 0);
        }

        $monthNames = [
            1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
            5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
            9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
        ];

        $periodLabel = $monthNames[(int)$selectedMonth] . ' ' . $year;

        // 2. Sales by Category
        $categoryRaw = DB::table('tb_sales')
            ->selectRaw('Category, COALESCE(SUM(Sls_Amnt), 0) as total')
            ->where('Year', $year)
            ->when($month && $month != '0' && $month != 0, function($q) use ($month) {
                return $q->where('Month', $month);
            })
            ->when($class && $class != '', function($q) use ($class) {
                return $q->where('Class', $class);
            })
            ->whereNotNull('Category')
            ->where('Category', '!=', '')
            ->groupBy('Category')
            ->orderByDesc('total')
            ->get();
        
        $categoryLabels = [];
        $categoryData = [];
        $categoryTotal = 0;
        
        foreach ($categoryRaw as $item) {
            $categoryLabels[] = $item->Category ?? 'Unknown';
            $value = floatval($item->total ?? 0);
            $categoryData[] = $value;
            $categoryTotal += $value;
        }

        // ================= REMAIN DETAILS TABLE =================
        
        $remainQuery = DB::table('tb_remain')
            ->where('Year', $year);
        
        if ($month && $month != '0' && $month != 0) {
            $remainQuery->where('Month', $month);
        }
        
        if ($class && $class != '') {
            $remainQuery->where('Class', $class);
        }
        
        if ($category && $category != '') {
            $remainQuery->where('Category', $category);
        }
        
        $remainDetails = $remainQuery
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

        $totalRemainRecords = $remainDetails->count();

        return [
            'cards' => [
                'budget_qty' => floatval($budgetQty),
                'budget_amount' => floatval($budgetAmount),
                'budget_gm' => floatval($budgetGM),
                'budget_gm_percent' => floatval($budgetGMPercent),
                
                'sales_qty' => floatval($salesQty),
                'sales_amount' => floatval($salesAmount),
                'sales_gm' => floatval($salesGM),
                'sales_gm_percent' => floatval($salesGMPercent),
                
                // ✅ ON HAND Cards
                'onhand_qty' => floatval($onHandQty),
                'onhand_amount' => floatval($onHandAmount),
                'onhand_gm' => floatval($onHandGM),
                'onhand_gm_percent' => floatval($onHandGMPercent),
            ],
            'charts' => [
                'budget_vs_actual' => [
                    'labels' => $bvaLabels,
                    'budget' => $bvaBudget,
                    'actual' => $bvaActual,
                    'periodLabel' => $periodLabel,
                ],
                'category' => [
                    'labels' => $categoryLabels,
                    'data' => $categoryData,
                    'total' => floatval($categoryTotal),
                ],
            ],
            'remain_details' => $remainDetails,
            'remain_debug' => [
                'total_records' => $totalRemainRecords,
                'returned_records' => $remainDetails->count(),
                'filters_applied' => [
                    'year' => $year,
                    'month' => $month ?: 'All',
                    'class' => $class ?: 'All',
                    'category' => $category ?: 'All',
                ]
            ]
        ];
    }

    public function getClasses()
    {
        $classes = DB::table('tb_sales')
            ->select('Class')
            ->distinct()
            ->whereNotNull('Class')
            ->where('Class', '!=', '')
            ->orderBy('Class')
            ->pluck('Class');
        
        return response()->json($classes);
    }

    public function getCategoriesByClass(Request $request)
    {
        $class = $request->query('class', '');
        
        $query = DB::table('tb_sales')
            ->select('Category')
            ->distinct()
            ->whereNotNull('Category')
            ->where('Category', '!=', '');
        
        if ($class && $class != '') {
            $query->where('Class', $class);
        }
        
        $categories = $query->orderBy('Category')->pluck('Category');
        
        return response()->json($categories);
    }

    public function getCategories()
    {
        $categories = DB::table('tb_sales')
            ->select('Category')
            ->distinct()
            ->whereNotNull('Category')
            ->where('Category', '!=', '')
            ->orderBy('Category')
            ->pluck('Category');
        
        return response()->json($categories);
    }
    
    public function debugRemain(Request $request)
    {
        $year = $request->query('year', date('Y'));
        $month = $request->query('month', 0);
        $class = $request->query('class', '');
        $category = $request->query('category', '');
        
        $totalRecords = DB::table('tb_remain')->count();
        
        $recordsByYear = DB::table('tb_remain')
            ->selectRaw('Year, COUNT(*) as count')
            ->groupBy('Year')
            ->orderBy('Year', 'desc')
            ->get();
        
        $sampleData = DB::table('tb_remain')
            ->limit(10)
            ->get();
        
        $filteredQuery = DB::table('tb_remain')
            ->where('Year', $year);
            
        if ($month && $month != '0' && $month != 0) {
            $filteredQuery->where('Month', $month);
        }
        if ($class && $class != '') {
            $filteredQuery->where('Class', $class);
        }
        if ($category && $category != '') {
            $filteredQuery->where('Category', $category);
        }
        
        $filteredCount = $filteredQuery->count();
        $filteredSample = $filteredQuery->limit(5)->get();
        
        return response()->json([
            'total_records' => $totalRecords,
            'records_by_year' => $recordsByYear,
            'sample_data' => $sampleData,
            'filtered_count' => $filteredCount,
            'filtered_sample' => $filteredSample,
            'filters' => [
                'year' => $year,
                'month' => $month ?: 'All',
                'class' => $class ?: 'All',
                'category' => $category ?: 'All',
            ]
        ]);
    }
}
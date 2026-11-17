<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class InventoryController extends Controller
{
    public function index()
    {
        return view('inventory.index');
    }

    public function getForms()
    {
        try {
            $forms = DB::table('tb_inventory')
                ->select('Form')->whereNotNull('Form')->where('Form', '!=', '')
                ->distinct()->orderBy('Form')->pluck('Form');
            return response()->json($forms);
        } catch (\Exception $e) {
            Log::error('Error in getForms:', ['error' => $e->getMessage()]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getTypesByForm(Request $request)
    {
        try {
            $form  = $request->query('form', '');
            $query = DB::table('tb_inventory')->select('Type')->distinct()
                ->whereNotNull('Type')->where('Type', '!=', '');
            if ($form && $form != '') {
                $query->where(function($q) use ($form) {
                    $q->where('Form', $form)->orWhere('Form', 'LIKE', "%{$form}%");
                });
            }
            return response()->json($query->orderBy('Type')->pluck('Type'));
        } catch (\Exception $e) {
            Log::error('Error in getTypesByForm:', ['error' => $e->getMessage()]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getSlocs(Request $request)
    {
        try {
            $form  = $request->query('form', '');
            $type  = $request->query('type', '');
            // ✅ Ambil Sloc dari kedua tabel, merge & deduplicate
            $slocsInventory = DB::table('tb_inventory')
                ->select('Sloc as sloc')
                ->whereNotNull('Sloc')->where('Sloc', '!=', '');
            if ($form && $form !== '') {
                $slocsInventory->where(function($q) use ($form) {
                    $q->where('Form', $form)->orWhere('Form', 'LIKE', "%{$form}%");
                });
            }
            if ($type && $type !== '') { $slocsInventory->where('Type', $type); }

            $slocsMonthly = DB::table('tb_monthlystock')
                ->select('SLoc as sloc')
                ->whereNotNull('SLoc')->where('SLoc', '!=', '');
            if ($form && $form !== '') {
                $slocsMonthly->where(function($q) use ($form) {
                    $q->where('Form', $form)->orWhere('Form', 'LIKE', "%{$form}%");
                });
            }
            if ($type && $type !== '') { $slocsMonthly->where('Type', $type); }

            $slocs = $slocsInventory->union($slocsMonthly)
                ->distinct()
                ->orderBy('sloc')
                ->pluck('sloc');

            return response()->json($slocs);
        } catch (\Exception $e) {
            Log::error('Error in getSlocs:', ['error' => $e->getMessage()]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getData(Request $request)
    {
        try {
            $year  = $request->query('year', date('Y'));
            $month = $request->query('month', 0);
            $form  = $request->query('form', '');
            $type  = $request->query('type', '');
            $sloc  = $request->query('sloc', '');

            $cacheKey = "inventory:data:{$year}:{$month}:{$form}:{$type}:{$sloc}";
            $data = $this->rememberLocked($cacheKey, 60, fn() => $this->getInventoryData($year, $month, $form, $type, $sloc));

            return response()->json($data);
        } catch (\Exception $e) {
            Log::error('Error in getData:', ['error' => $e->getMessage(), 'line' => $e->getLine()]);
            return response()->json(['error' => $e->getMessage(), 'line' => $e->getLine()], 500);
        }
    }

    private function getInventoryData($year, $month, $form = '', $type = '', $sloc = '')
    {
        $selectedMonth = $month ?: date('m');
        return [
            'year'   => $year,
            'month'  => $selectedMonth,
            'cards'  => $this->getCardsData($year, $selectedMonth, $form, $type, $sloc),
            'charts' => [
                'monthly_amount' => $this->getMonthlyAmountByForm($year, $form, $type, $sloc),
                'monthly_qty'    => $this->getMonthlyQtyByForm($year, $form, $type, $sloc),
                'fg_solid'       => $this->getFGBreakdownWithCat('FG - Solid',  $year, $selectedMonth, $form, $type, $sloc),
                'fg_liquid'      => $this->getFGBreakdownWithCat('FG - Liquid', $year, $selectedMonth, $form, $type, $sloc),
                'forecast_table' => $this->getInventoryListTable($year, $selectedMonth),
            ],
        ];
    }

    // ─── HELPER: apply common filters ke tb_inventory ───────────────────────────
    private function applyInventoryFilters($query, $form, $type, $sloc)
    {
        $query->whereNotNull('Form')->where('Form', '!=', '');
        if ($form && $form !== '') {
            $query->where(function($q) use ($form) {
                $q->where('Form', $form)->orWhere('Form', 'LIKE', "%{$form}%");
            });
        }
        if ($type && $type !== '') { $query->where('Type', $type); }
        if ($sloc && $sloc !== '') { $query->where('Sloc', $sloc); }
        return $query;
    }

    // ─── HELPER: apply filters langsung ke query tb_monthlystock ────────────────
    // ✅ SLoc sekarang ada di tb_monthlystock setelah fix sync
    private function applyMonthlyStockFilters($query, $formFilter, $type, $sloc = '')
    {
        if ($formFilter && $formFilter !== '') {
            $query->where(function($q) use ($formFilter) {
                $q->where('Form', $formFilter)->orWhere('Form', 'LIKE', "%{$formFilter}%");
            });
        }
        if ($type && $type !== '') {
            $query->where('Type', $type);
        }
        if ($sloc && $sloc !== '') {
            $query->where('SLoc', $sloc); // ✅ SLoc sudah tersync dari Access
        }
        return $query;
    }

    // ─── CARDS ──────────────────────────────────────────────────────────────────
    private function getCardsData($year, $month, $form = '', $type = '', $sloc = '')
    {
        try {
            $cards = [
                'raw_material' => ['qty' => 0, 'unit_qty' => 0, 'amt' => 0],
                'fg_solid'     => ['qty' => 0, 'unit_qty' => 0, 'amt' => 0],
                'fg_liquid'    => ['qty' => 0, 'unit_qty' => 0, 'amt' => 0],
                'base_solid'   => ['qty' => 0, 'unit_qty' => 0, 'amt' => 0],
                'base_liquid'  => ['qty' => 0, 'unit_qty' => 0, 'amt' => 0],
                'packaging'    => ['qty' => 0, 'unit_qty' => 0, 'amt' => 0],
                'spareparts'   => ['qty' => 0, 'unit_qty' => 0, 'amt' => 0],
                'solar'        => ['qty' => 0, 'unit_qty' => 0, 'amt' => 0],
                'others'       => ['qty' => 0, 'unit_qty' => 0, 'amt' => 0],
                'total'        => ['qty_kg' => 0, 'qty_pcs' => 0, 'qty_l' => 0, 'amt_total' => 0, 'total_product' => 0],
            ];

            // QUERY 1: Amount + Qty per Form & Unit
            // Amount/Quantity are already numeric columns (bigint/decimal) — no CAST/REPLACE needed,
            // that per-row string manipulation was pure overhead on a full table scan.
            $amtData = $this->applyInventoryFilters(
                DB::table('tb_inventory')->selectRaw('
                    Form, Unit,
                    SUM(Amount) as total_amt,
                    SUM(Quantity) as total_qty
                '),
                $form, $type, $sloc
            )->groupBy('Form', 'Unit')->get();

            // QUERY 2: COUNT DISTINCT ProductCode per Form
            $productData = $this->applyInventoryFilters(
                DB::table('tb_inventory')
                    ->selectRaw('Form, COUNT(DISTINCT ProductCode) as total_product')
                    ->whereNotNull('ProductCode')->where('ProductCode', '!=', ''),
                $form, $type, $sloc
            )->groupBy('Form')->get();

            // Build product count map
            $productCountMap = [];
            foreach ($productData as $row) {
                $key = $this->normalizeFormName(trim($row->Form ?? ''));
                $productCountMap[$key] = ($productCountMap[$key] ?? 0) + intval($row->total_product);
            }

            // Proses amount + qty per form
            foreach ($amtData as $item) {
                $formName = trim($item->Form ?? '');
                $unit     = strtoupper(trim($item->Unit ?? ''));
                $amt      = floatval($item->total_amt ?? 0);
                $qty      = floatval($item->total_qty ?? 0);

                if (in_array($unit, ['KG', 'KILOGRAM']))           $cards['total']['qty_kg']  += $qty;
                elseif (in_array($unit, ['PCS', 'PC', 'PIECES']))  $cards['total']['qty_pcs'] += $qty;
                elseif (in_array($unit, ['L', 'LITER']))           $cards['total']['qty_l']   += $qty;
                $cards['total']['amt_total'] += $amt;

                $cardKey = match(true) {
                    stripos($formName, 'Raw Material') !== false || stripos($formName, 'Raw-Material') !== false => 'raw_material',
                    stripos($formName, 'FG') !== false && stripos($formName, 'Solid') !== false  => 'fg_solid',
                    stripos($formName, 'FG') !== false && stripos($formName, 'Liquid') !== false => 'fg_liquid',
                    stripos($formName, 'Base') !== false && stripos($formName, 'Solid') !== false  => 'base_solid',
                    stripos($formName, 'Base') !== false && stripos($formName, 'Liquid') !== false => 'base_liquid',
                    stripos($formName, 'Packaging') !== false || stripos($formName, 'Pack') !== false => 'packaging',
                    stripos($formName, 'Sparepart') !== false || stripos($formName, 'Spare Part') !== false => 'spareparts',
                    stripos($formName, 'Solar') !== false => 'solar',
                    default => 'others',
                };
                $cards[$cardKey]['amt']      += $amt;
                $cards[$cardKey]['unit_qty'] += $qty;
            }

            $formToCard = [
                'Raw Material' => 'raw_material', 'FG - Solid' => 'fg_solid',
                'FG - Liquid'  => 'fg_liquid',    'Base Solid' => 'base_solid',
                'Base Liquid'  => 'base_liquid',  'Packaging'  => 'packaging',
                'Spareparts'   => 'spareparts',   'Solar'      => 'solar',
                'Others'       => 'others',
            ];
            foreach ($formToCard as $formKey => $cardKey) {
                $cards[$cardKey]['qty'] = $productCountMap[$formKey] ?? 0;
            }
            $cards['total']['total_product'] = array_sum($productCountMap);

            return $cards;

        } catch (\Exception $e) {
            Log::error('Error in getCardsData:', ['error' => $e->getMessage(), 'line' => $e->getLine()]);
            throw $e;
        }
    }

    // ─── MONTHLY AMOUNT ─────────────────────────────────────────────────────────
    private function getMonthlyAmountByForm($currentYear, $formFilter = '', $type = '', $sloc = '')
    {
        try {
            $previousYear = $currentYear - 1;
            $monthLabels  = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
            $forms        = ['Raw Material','FG - Solid','FG - Liquid','Base Solid','Base Liquid','Packaging','Spareparts','Solar','Others'];

            $dataPrevYear    = array_fill_keys($forms, array_fill(0, 12, 0));
            $dataCurrentYear = array_fill_keys($forms, array_fill(0, 12, 0));

            foreach ([[$previousYear, &$dataPrevYear], [$currentYear, &$dataCurrentYear]] as [$yr, &$target]) {
                $q = DB::table('tb_monthlystock')
                    ->select('Form', 'Month', DB::raw('SUM(StockValue) as total_value'))
                    ->where('Year', $yr);

                // ✅ Filter Form, Type, SLoc langsung ke tb_monthlystock
                $this->applyMonthlyStockFilters($q, $formFilter, $type, $sloc);

                foreach ($q->groupBy('Form', 'Month')->get() as $row) {
                    $idx      = intval($row->Month) - 1;
                    $formName = $this->normalizeFormName(trim($row->Form ?? ''));
                    if ($idx >= 0 && $idx < 12 && isset($target[$formName])) {
                        $target[$formName][$idx] = floatval($row->total_value ?? 0);
                    }
                }
            }

            return [
                'labels'        => $monthLabels,
                'forms'         => $forms,
                'previous_year' => $dataPrevYear,
                'current_year'  => $dataCurrentYear,
                'year_prev'     => $previousYear,
                'year_curr'     => $currentYear,
            ];
        } catch (\Exception $e) {
            Log::error('Error in getMonthlyAmountByForm:', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    // ─── MONTHLY QTY ────────────────────────────────────────────────────────────
    private function getMonthlyQtyByForm($currentYear, $formFilter = '', $type = '', $sloc = '')
    {
        try {
            $previousYear = $currentYear - 1;
            $monthLabels  = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
            $forms        = ['Raw Material','FG - Solid','FG - Liquid','Base Solid','Base Liquid','Packaging','Spareparts','Solar','Others'];

            $dataPrevYear    = array_fill_keys($forms, array_fill(0, 12, 0));
            $dataCurrentYear = array_fill_keys($forms, array_fill(0, 12, 0));

            foreach ([[$previousYear, &$dataPrevYear], [$currentYear, &$dataCurrentYear]] as [$yr, &$target]) {
                $q = DB::table('tb_monthlystock')
                    ->select('Form', 'Month', DB::raw('SUM(StockQty) as total_qty'))
                    ->where('Year', $yr);

                // ✅ Filter Form, Type, SLoc langsung ke tb_monthlystock
                $this->applyMonthlyStockFilters($q, $formFilter, $type, $sloc);

                foreach ($q->groupBy('Form', 'Month')->get() as $row) {
                    $idx      = intval($row->Month) - 1;
                    $formName = $this->normalizeFormName(trim($row->Form ?? ''));
                    if ($idx >= 0 && $idx < 12 && isset($target[$formName])) {
                        $target[$formName][$idx] = floatval($row->total_qty ?? 0);
                    }
                }
            }

            return [
                'labels'        => $monthLabels,
                'forms'         => $forms,
                'previous_year' => $dataPrevYear,
                'current_year'  => $dataCurrentYear,
                'year_prev'     => $previousYear,
                'year_curr'     => $currentYear,
            ];
        } catch (\Exception $e) {
            Log::error('Error in getMonthlyQtyByForm:', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    private function normalizeFormName($formName)
    {
        $f = strtolower(trim($formName));
        if (strpos($f, 'raw material') !== false || strpos($f, 'raw-material') !== false) return 'Raw Material';
        if (strpos($f, 'fg') !== false && strpos($f, 'solid') !== false)  return 'FG - Solid';
        if (strpos($f, 'fg') !== false && strpos($f, 'liquid') !== false) return 'FG - Liquid';
        if (strpos($f, 'base') !== false && strpos($f, 'solid') !== false)  return 'Base Solid';
        if (strpos($f, 'base') !== false && strpos($f, 'liquid') !== false) return 'Base Liquid';
        if (strpos($f, 'packaging') !== false) return 'Packaging';
        if (strpos($f, 'sparepart') !== false) return 'Spareparts';
        if (strpos($f, 'solar') !== false)     return 'Solar';
        return 'Others';
    }

    private function getFGBreakdownWithCat($formType, $year, $month, $form = '', $type = '', $sloc = '')
    {
        try {
            $applyFilters = function ($query) use ($formType, $form, $type, $sloc) {
                $query->whereNotNull('Form')
                    ->where(function ($q) use ($formType) {
                        $s = str_replace([' ', '-'], '', strtolower($formType));
                        if (strpos($s, 'fgsolid') !== false)      $q->where('Form', 'LIKE', '%FG%Solid%');
                        elseif (strpos($s, 'fgliquid') !== false) $q->where('Form', 'LIKE', '%FG%Liquid%');
                    });
                if ($form && $form !== '') {
                    $query->where(function ($q) use ($form) {
                        $q->where('Form', $form)->orWhere('Form', 'LIKE', "%{$form}%");
                    });
                }
                if ($type && $type !== '') { $query->where('Type', $type); }
                if ($sloc && $sloc !== '') { $query->where('Sloc', $sloc); }
                return $query;
            };

            // Category totals aggregated in SQL (few groups) instead of pulling every matching row into PHP.
            $catRows = $applyFilters(DB::table('tb_inventory'))
                ->selectRaw("
                    CASE WHEN UPPER(TRIM(COALESCE(FGCat, ''))) IN ('A','B','C')
                         THEN UPPER(TRIM(FGCat)) ELSE 'X' END as cat,
                    SUM(Quantity) as qty
                ")
                ->groupBy('cat')
                ->pluck('qty', 'cat');

            $fgcatSummary = ['A' => 0, 'B' => 0, 'C' => 0, 'X' => 0];
            $totalQty = 0;
            foreach ($fgcatSummary as $cat => $_) {
                $fgcatSummary[$cat] = floatval($catRows[$cat] ?? 0);
                $totalQty += $fgcatSummary[$cat];
            }

            // Top 8 types by quantity — SUM + ORDER BY + LIMIT pushed to SQL.
            $breakdown = $applyFilters(DB::table('tb_inventory'))
                ->selectRaw("COALESCE(NULLIF(TRIM(Type), ''), 'Unknown') as type_name, SUM(Quantity) as qty")
                ->groupBy('type_name')
                ->orderByDesc('qty')
                ->limit(8)
                ->pluck('qty', 'type_name')
                ->map(fn($qty) => floatval($qty))
                ->toArray();

            return [
                'cat_summary' => $fgcatSummary,
                'total_qty'   => $totalQty,
                'breakdown'   => $breakdown,
            ];
        } catch (\Exception $e) {
            Log::error("Error in getFGBreakdownWithCat ({$formType}):", ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    private function getInventoryListTable($year, $month)
    {
        try {
            $categories = ['Raw Material','FG - Solid','Base Solid','FG - Liquid','Base Liquid'];
            $table = [];

            // "Expired" holds a status flag (e.g. the literal text 'EXPIRED'), not a parseable date —
            // any non-empty value is treated as expired (matches the original strtotime()-always-true behavior).
            // Doing the expired/scenario split as SUM(CASE WHEN ...) means one aggregate row per category
            // instead of GROUP BY Scenario, Expired pulling back one row per near-unique batch.
            foreach ($categories as $category) {
                $row = DB::table('tb_inventory')->whereNotNull('Form')
                    ->where(function($query) use ($category) {
                        $s = str_replace([' ','-'], '', strtolower($category));
                        if (strpos($s, 'fgsolid') !== false)        $query->where('Form', 'LIKE', '%FG%Solid%');
                        elseif (strpos($s, 'fgliquid') !== false)   $query->where('Form', 'LIKE', '%FG%Liquid%');
                        elseif (strpos($s, 'basesolid') !== false)  $query->where('Form', 'LIKE', '%Base%Solid%');
                        elseif (strpos($s, 'baseliquid') !== false) $query->where('Form', 'LIKE', '%Base%Liquid%');
                        else $query->where('Form', $category)->orWhere('Form', 'LIKE', "%{$category}%");
                    })
                    ->selectRaw("
                        SUM(CASE WHEN Expired IS NOT NULL AND Expired != '' THEN Quantity ELSE 0 END) as qty_expired,
                        SUM(CASE WHEN Expired IS NOT NULL AND Expired != '' THEN Amount ELSE 0 END) as amt_expired,
                        SUM(CASE WHEN LOWER(TRIM(COALESCE(Scenario,''))) IN ('scenario a','a') THEN Quantity ELSE 0 END) as qty_a,
                        SUM(CASE WHEN LOWER(TRIM(COALESCE(Scenario,''))) IN ('scenario a','a') THEN Amount ELSE 0 END) as amt_a,
                        SUM(CASE WHEN LOWER(TRIM(COALESCE(Scenario,''))) IN ('scenario b','b') THEN Quantity ELSE 0 END) as qty_b,
                        SUM(CASE WHEN LOWER(TRIM(COALESCE(Scenario,''))) IN ('scenario b','b') THEN Amount ELSE 0 END) as amt_b,
                        SUM(CASE WHEN LOWER(TRIM(COALESCE(Scenario,''))) IN ('scenario c','c') THEN Quantity ELSE 0 END) as qty_c,
                        SUM(CASE WHEN LOWER(TRIM(COALESCE(Scenario,''))) IN ('scenario c','c') THEN Amount ELSE 0 END) as amt_c
                    ")
                    ->first();

                $table[$category] = [
                    'qty_expired' => floatval($row->qty_expired ?? 0), 'amt_expired' => floatval($row->amt_expired ?? 0),
                    'qty_a' => floatval($row->qty_a ?? 0), 'amt_a' => floatval($row->amt_a ?? 0),
                    'qty_b' => floatval($row->qty_b ?? 0), 'amt_b' => floatval($row->amt_b ?? 0),
                    'qty_c' => floatval($row->qty_c ?? 0), 'amt_c' => floatval($row->amt_c ?? 0),
                ];
            }

            return $table;
        } catch (\Exception $e) {
            Log::error('Error in getInventoryListTable:', ['error' => $e->getMessage()]);
            throw $e;
        }
    }
}
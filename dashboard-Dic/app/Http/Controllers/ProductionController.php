<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ProductionController extends Controller
{
    public function index()
    {
        return view('production.index');
    }

    public function getData(Request $request)
    {
        $year = $request->query('year');
        $month = $request->query('month', 0);
        $factory = $request->query('factory', '');
        $machine = $request->query('machine', '');
        $type = $request->query('type', '');

        $cacheKey = "production:data:{$year}:{$month}:{$factory}:{$machine}:{$type}";
        $productionData = $this->rememberLocked($cacheKey, 60, function () use ($year, $month, $factory, $machine, $type) {
            return $this->getProductionData($year, $month, $factory, $machine, $type);
        });

        return response()->json($productionData);
    }

    /**
     * whereYear()/whereMonth() wrap ScheduleDate in a function, which makes the condition
     * non-sargable (MySQL can't use a plain index on the column). A date-range comparison
     * on the raw column can use idx_production_scheduledate instead.
     */
    private function applyDateFilter($query, $year, $month)
    {
        if ($year && $month && $month != 0) {
            $start = sprintf('%04d-%02d-01', $year, $month);
            $end   = date('Y-m-t', strtotime($start));
            $query->whereBetween('ScheduleDate', [$start, $end]);
        } elseif ($year) {
            $query->whereBetween('ScheduleDate', ["{$year}-01-01", "{$year}-12-31"]);
        }
        return $query;
    }

    private function applyCommonFilters($query, $year, $month, $factory, $machine, $type)
    {
        $this->applyDateFilter($query, $year, $month);
        $query->when($factory && $factory != '', fn($q) => $q->where('Factory', $factory))
              ->when($machine && $machine != '', fn($q) => $q->where('MachineName', $machine))
              ->when($type && $type != '', fn($q) => $q->where('Type', $type));
        return $query;
    }

    private function getProductionData($year, $month, $factory = '', $machine = '', $type = '')
    {
        // ================= CARDS (1 query instead of 4) =================

        $cardTotals = $this->applyCommonFilters(
            DB::table('tb_production')->selectRaw('
                COALESCE(SUM(TargetQty), 0) as target_qty,
                COALESCE(SUM(ResultQty), 0) as result_qty,
                COUNT(DISTINCT id_production) as total_products,
                SUM(CASE WHEN ResultQty > 0 THEN 1 ELSE 0 END) as products_with_result
            '),
            $year, $month, $factory, $machine, $type
        )->first();

        $targetQty = floatval($cardTotals->target_qty);
        $resultQty = floatval($cardTotals->result_qty);
        $achievement = $targetQty > 0 ? round(($resultQty / $targetQty) * 100, 2) : 0;
        $totalProducts = (int) $cardTotals->total_products;
        $productsWithResult = (int) $cardTotals->products_with_result;

        // ================= CHARTS =================

        // 1. Production by Factory (Overlap Bar)
        $byFactory = $this->applyCommonFilters(
            DB::table('tb_production')->selectRaw('Factory, SUM(TargetQty) as target, SUM(ResultQty) as result'),
            $year, $month, $factory, $machine, $type
        )->groupBy('Factory')->get();

        $productionByFactory = [];
        foreach ($byFactory as $item) {
            $productionByFactory[$item->Factory] = [
                'target' => floatval($item->target ?? 0),
                'result' => floatval($item->result ?? 0),
            ];
        }

        // 2. Production by Machine
        $byMachine = $this->applyCommonFilters(
            DB::table('tb_production')->selectRaw('MachineName, SUM(ResultQty) as total'),
            $year, $month, $factory, '', $type
        )->groupBy('MachineName')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        $machineData = [];
        foreach ($byMachine as $item) {
            $machineData[$item->MachineName] = floatval($item->total ?? 0);
        }

        // 3. Production by Form (Pie Chart)
        $byForm = $this->applyCommonFilters(
            DB::table('tb_production')->selectRaw('Form, SUM(ResultQty) as total'),
            $year, $month, $factory, $machine, $type
        )->whereNotNull('Form')
            ->where('Form', '!=', '')
            ->groupBy('Form')
            ->orderByDesc('total')
            ->get();

        $formData = [];
        foreach ($byForm as $item) {
            $formData[$item->Form] = floatval($item->total ?? 0);
        }

        // 4. Production by Category (Filter: FG-Solid & FG-Liquid only)
        $byCategory = $this->applyCommonFilters(
            DB::table('tb_production')->selectRaw('FGCat, SUM(ResultQty) as total'),
            $year, $month, $factory, $machine, $type
        )->whereIn('Form', ['FG - Solid', 'FG - Liquid'])
            ->whereNotNull('FGCat')
            ->where('FGCat', '!=', '')
            ->groupBy('FGCat')
            ->orderByDesc('total')
            ->get();

        $categoryData = [];
        foreach ($byCategory as $item) {
            $categoryData[$item->FGCat] = floatval($item->total ?? 0);
        }

        // ================= TABLE DATA =================
        $tableData = $this->applyCommonFilters(
            DB::table('tb_production')->select(
                'ProductCode',
                'ProductName',
                'Batch',
                'RMUse as Target',
                'FGResult as Result',
                'Yield_precent as Yield',
                'FGCat'
            ),
            $year, $month, $factory, $machine, $type
        )->where('ResultQty', '>', 0)
            ->orderBy('ScheduleDate', 'desc')
            ->orderBy('ProductCode')
            ->get()
            ->map(function($item) {
                return [
                    'ProductCode' => (string) $item->ProductCode,
                    'ProductName' => $item->ProductName,
                    'Batch' => $item->Batch,
                    'Target' => floatval($item->Target ?? 0),
                    'Result' => floatval($item->Result ?? 0),
                    'Yield' => floatval($item->Yield ?? 0),
                    'FGCat' => $item->FGCat,
                ];
            })
            ->toArray();

        return [
            'cards' => [
                'target' => $targetQty,
                'result' => $resultQty,
                'achievement' => $achievement,
                'products' => $totalProducts,
                'products_with_result' => $productsWithResult,
            ],
            'charts' => [
                'by_factory' => $productionByFactory,
                'by_machine' => $machineData,
                'by_form' => $formData,
                'by_category' => $categoryData,
            ],
            'table' => $tableData,
        ];
    }

    // ✅ Endpoint untuk load Factories
    public function getFactories()
    {
        $factories = DB::table('tb_production')
            ->select('Factory')
            ->distinct()
            ->whereNotNull('Factory')
            ->where('Factory', '!=', '')
            ->orderBy('Factory')
            ->pluck('Factory');

        return response()->json($factories);
    }

    // ✅ Endpoint untuk load Machine Names (filtered by Factory)
    public function getMachines(Request $request)
    {
        $factory = $request->query('factory', '');

        $machines = DB::table('tb_production')
            ->select('MachineName')
            ->when($factory && $factory != '', fn($q) => $q->where('Factory', $factory))
            ->distinct()
            ->whereNotNull('MachineName')
            ->where('MachineName', '!=', '')
            ->orderBy('MachineName')
            ->pluck('MachineName');

        return response()->json($machines);
    }

    // ✅ Endpoint untuk load Types (filtered by Factory and Machine)
    public function getTypes(Request $request)
    {
        $factory = $request->query('factory', '');
        $machine = $request->query('machine', '');

        $types = DB::table('tb_production')
            ->select('Type')
            ->when($factory && $factory != '', fn($q) => $q->where('Factory', $factory))
            ->when($machine && $machine != '', fn($q) => $q->where('MachineName', $machine))
            ->distinct()
            ->whereNotNull('Type')
            ->where('Type', '!=', '')
            ->orderBy('Type')
            ->pluck('Type');

        return response()->json($types);
    }
}

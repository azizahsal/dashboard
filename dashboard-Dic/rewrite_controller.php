<?php
$content = <<<'PHP'
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DailyController extends Controller
{
    public function index()
    {
        $forms = DB::table('tb_daily')
            ->select('Form')
            ->distinct()
            ->orderBy('Form')
            ->pluck('Form');

        return view('daily.index', compact('forms'));
    }

    // =============================================
    // DAILY DATA
    // =============================================
    public function getData(Request $request)
    {
        $year  = $request->query('year');
        $month = $request->query('month', 0);
        $form  = $request->query('form');
        $type  = $request->query('type');

        return response()->json($this->getDailyData($year, $month, $form, $type));
    }

    public function getTypes(Request $request)
    {
        $form = $request->query('form');

        $types = DB::table('tb_daily')
            ->select('Type')
            ->when($form, fn($q) => $q->where('Form', $form))
            ->distinct()
            ->orderBy('Type')
            ->pluck('Type');

        return response()->json($types);
    }

    private function getDailyData($year, $month, $form = null, $type = null)
    {
        $totalProduction = DB::table('tb_daily')
            ->when($year,                 fn($q) => $q->whereYear('Dates', $year))
            ->when($month && $month != 0, fn($q) => $q->whereMonth('Dates', $month))
            ->when($form,                 fn($q) => $q->where('Form', $form))
            ->when($type,                 fn($q) => $q->where('Type', $type))
            ->sum('Production');

        $totalSales = DB::table('tb_daily')
            ->when($year,                 fn($q) => $q->whereYear('Dates', $year))
            ->when($month && $month != 0, fn($q) => $q->whereMonth('Dates', $month))
            ->when($form,                 fn($q) => $q->where('Form', $form))
            ->when($type,                 fn($q) => $q->where('Type', $type))
            ->sum('Sales');

        $avgProduction = DB::table('tb_daily')
            ->when($year,                 fn($q) => $q->whereYear('Dates', $year))
            ->when($month && $month != 0, fn($q) => $q->whereMonth('Dates', $month))
            ->when($form,                 fn($q) => $q->where('Form', $form))
            ->when($type,                 fn($q) => $q->where('Type', $type))
            ->avg('Production');

        $avgSales = DB::table('tb_daily')
            ->when($year,                 fn($q) => $q->whereYear('Dates', $year))
            ->when($month && $month != 0, fn($q) => $q->whereMonth('Dates', $month))
            ->when($form,                 fn($q) => $q->where('Form', $form))
            ->when($type,                 fn($q) => $q->where('Type', $type))
            ->avg('Sales');

        $dailyDataRaw = DB::table('tb_daily')
            ->selectRaw('DAY(Dates) as day, SUM(Production) as total_production, SUM(Sales) as total_sales')
            ->when($year,                 fn($q) => $q->whereYear('Dates', $year))
            ->when($month && $month != 0, fn($q) => $q->whereMonth('Dates', $month))
            ->when($form,                 fn($q) => $q->where('Form', $form))
            ->when($type,                 fn($q) => $q->where('Type', $type))
            ->groupBy(DB::raw('DAY(Dates)'))
            ->orderBy(DB::raw('DAY(Dates)'), 'asc')
            ->get();

        $productionDaily     = [];
        $salesDaily          = [];
        $productionKumulatif = [];
        $salesKumulatif      = [];
        $kumulatifProd       = 0;
        $kumulatifSales      = 0;

        foreach ($dailyDataRaw as $item) {
            $day   = $item->day;
            $prod  = $item->total_production ?? 0;
            $sales = $item->total_sales ?? 0;

            $productionDaily[$day]     = $prod;
            $salesDaily[$day]          = $sales;
            $kumulatifProd            += $prod;
            $kumulatifSales           += $sales;
            $productionKumulatif[$day] = $kumulatifProd;
            $salesKumulatif[$day]      = $kumulatifSales;
        }

        return [
            'cards' => [
                'total_production' => $totalProduction ?? 0,
                'total_sales'      => $totalSales ?? 0,
                'avg_production'   => round($avgProduction ?? 0, 2),
                'avg_sales'        => round($avgSales ?? 0, 2),
            ],
            'charts' => [
                'production_daily'     => $productionDaily,
                'sales_daily'          => $salesDaily,
                'production_kumulatif' => $productionKumulatif,
                'sales_kumulatif'      => $salesKumulatif,
            ],
        ];
    }

    // =============================================
    // RM LEVEL
    // =============================================
    public function getRmLevelFilters()
    {
        $types = DB::table('tb_rmlevel')
            ->select('Type')
            ->distinct()
            ->orderBy('Type')
            ->pluck('Type')
            ->filter()
            ->values();

        $names = DB::table('tb_rmlevel')
            ->select('MaterialName')
            ->distinct()
            ->orderBy('MaterialName')
            ->pluck('MaterialName')
            ->filter()
            ->values();

        // Mapping type -> list material names
        $typeNames = [];
        DB::table('tb_rmlevel')
            ->select('Type', 'MaterialName')
            ->distinct()
            ->orderBy('MaterialName')
            ->get()
            ->each(function($row) use (&$typeNames) {
                if ($row->Type && $row->MaterialName) {
                    $typeNames[$row->Type][] = $row->MaterialName;
                }
            });

        return response()->json([
            'types'      => $types,
            'names'      => $names,
            'type_names' => $typeNames,
        ]);
    }

    public function getRmLevelData(Request $request)
    {
        $year  = $request->query('year',  now()->year);
        $month = $request->query('month', 0);
        $type  = $request->query('type',  '');
        $name  = $request->query('name',  '');

        $rows = DB::table('tb_rmlevel')
            ->when($year,                 fn($q) => $q->whereYear('Date', $year))
            ->when($month && $month != 0, fn($q) => $q->whereMonth('Date', $month))
            ->when($type,                 fn($q) => $q->where('Type', $type))
            ->when($name,                 fn($q) => $q->where('MaterialName', $name))
            ->orderBy('MaterialName')
            ->get();

        return response()->json([
            'labels'   => $rows->pluck('MaterialName'),
            'stock'    => $rows->pluck('Stock'),
            'os'       => $rows->pluck('OS'),
            'reserved' => $rows->pluck('Reserved'),
            'max_use'  => $rows->pluck('MaxUse'),
            'avg_use'  => $rows->pluck('AvgUse'),
            'min_use'  => $rows->pluck('MinUse'),
        ]);
    }
}
PHP;

file_put_contents('app/Http/Controllers/DailyController.php', $content);
echo "OK: DailyController.php rewritten\n";

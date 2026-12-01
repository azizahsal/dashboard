<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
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

        $cacheKey = "daily:data:{$year}:{$month}:{$form}:{$type}";
        $data = $this->rememberLocked($cacheKey, 60, function () use ($year, $month, $form, $type) {
            return $this->getDailyData($year, $month, $form, $type);
        });

        return response()->json($data);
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

    /**
     * whereYear()/whereMonth() wrap Dates in a function, which prevents MySQL from using a plain
     * index on the column. A date-range comparison on the raw column can use idx_daily_dates instead.
     */
    private function applyDateFilter($query, $year, $month)
    {
        if ($year && $month && $month != 0) {
            $start = sprintf('%04d-%02d-01', $year, $month);
            $end   = date('Y-m-t', strtotime($start));
            $query->whereBetween('Dates', [$start, $end]);
        } elseif ($year) {
            $query->whereBetween('Dates', ["{$year}-01-01", "{$year}-12-31"]);
        }
        return $query;
    }

   private function getDailyData($year, $month, $form = null, $type = null)
{
    $applyFilters = function ($query) use ($year, $month, $form, $type) {
        $this->applyDateFilter($query, $year, $month);
        $query->when($form, fn($q) => $q->where('Form', $form))
              ->when($type, fn($q) => $q->where('Type', $type));
        return $query;
    };

    $dailyDataRaw = $applyFilters(
        DB::table('tb_daily')
            ->selectRaw('DAY(Dates) as day, SUM(Production) as total_production, SUM(Sales) as total_sales')
    )->groupBy(DB::raw('DAY(Dates)'))
        ->orderBy(DB::raw('DAY(Dates)'), 'asc')
        ->get();

    $productionDaily     = [];
    $salesDaily          = [];
    $productionKumulatif = [];
    $salesKumulatif      = [];
    $kumulatifProd       = 0;
    $kumulatifSales      = 0;

    // Pembagi: hitung hari yang datanya > 0, dihitung TERPISAH untuk production & sales
    $hariAdaProduksi = 0;
    $hariAdaSales    = 0;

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

        if ($prod > 0) {
            $hariAdaProduksi++;
        }
        if ($sales > 0) {
            $hariAdaSales++;
        }
    }

    $totalProduction = $kumulatifProd;
    $totalSales       = $kumulatifSales;

    $avgProduction = $hariAdaProduksi > 0 ? $totalProduction / $hariAdaProduksi : 0;
    $avgSales      = $hariAdaSales > 0    ? $totalSales / $hariAdaSales       : 0;

    return [
        'cards' => [
            'total_production' => $totalProduction,
            'total_sales'      => $totalSales,
            'avg_production'   => round($avgProduction, 2),
            'avg_sales'        => round($avgSales, 2),
        ],
        'charts' => [
            'production_daily'     => $productionDaily,
            'sales_daily'          => $salesDaily,
            'production_kumulatif' => $productionKumulatif,
            'sales_kumulatif'      => $salesKumulatif,
        ],
    ];
}

/**
 * Jumlah hari kerja (Senin-Jumat) yang sudah "berjalan":
 * - Bulan berjalan (bulan & tahun ini) -> hitung dari tgl 1 s.d. HARI INI.
 * - Bulan sudah lewat -> hitung full 1 bulan (semua weekday di bulan itu).
 * - Bulan di masa depan -> 0.
 * Mode tahunan (month = 0) mengikuti pola yang sama tapi rentang setahun.
 */
private function getRunningWeekdays($year, $month)
{
    $now = now();

    if ($month && $month != 0) {
        $start = \Carbon\Carbon::createFromDate($year, $month, 1)->startOfDay();

        if ($start->greaterThan($now)) {
            return 0; // bulan di masa depan
        }

        $end = ((int)$year === $now->year && (int)$month === $now->month)
            ? $now->copy()->startOfDay()      // bulan berjalan -> sampai hari ini
            : $start->copy()->endOfMonth();   // bulan sudah lewat -> full sebulan

        return $this->countWeekdays($start, $end);
    }

    // Mode tahunan
    $start = \Carbon\Carbon::createFromDate($year, 1, 1)->startOfDay();

    if ($start->greaterThan($now)) {
        return 0;
    }

    $end = ((int)$year === $now->year)
        ? $now->copy()->startOfDay()
        : $start->copy()->endOfYear();

    return $this->countWeekdays($start, $end);
}

/**
 * Hitung jumlah hari kerja (Senin-Jumat), inklusif start & end.
 */
private function countWeekdays(\Carbon\Carbon $start, \Carbon\Carbon $end)
{
    if ($end->lessThan($start)) {
        return 0;
    }

    $count = 0;
    foreach (\Carbon\CarbonPeriod::create($start, $end) as $date) {
        if (!$date->isWeekend()) {
            $count++;
        }
    }

    return $count;
}

    // =============================================
    // RM LEVEL
    // =============================================
    public function getRmLevelFilters()
    {
        return response()->json($this->rememberLocked('rmlevel:filters', 300, function () {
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

            return [
                'types'      => $types,
                'names'      => $names,
                'type_names' => $typeNames,
            ];
        }));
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
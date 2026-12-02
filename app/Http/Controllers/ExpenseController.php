<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use ZipArchive;

class ExpenseController extends Controller
{
    private const EXCEL_PATH = 'D:\\Data\\Expense.xlsx';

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

    private function resolveExcelFile(): ?string
    {
        $candidates = [
            self::EXCEL_PATH,
            str_replace('.xlsx', '.xls', self::EXCEL_PATH),
        ];

        foreach ($candidates as $path) {
            if (is_file($path) && is_readable($path)) {
                return $path;
            }
        }

        return null;
    }

    private function loadExcelRows(string $filePath): array
    {
        $mtime = @filemtime($filePath) ?: 0;
        $cacheKey = 'expense_excel_rows_' . md5($filePath . '|' . $mtime);

        return Cache::remember($cacheKey, now()->addHours(12), function () use ($filePath) {
            if (class_exists(IOFactory::class)) {
                $spreadsheet = IOFactory::load($filePath);
                $sheet = $spreadsheet->getActiveSheet();
                $rawRows = $sheet->toArray(null, true, true, false);
            } else {
                $rawRows = $this->readXlsxViaZip($filePath);
            }

            if (empty($rawRows)) {
                return [];
            }

            $headerRowIndex = null;
            $headers = [];
            foreach ($rawRows as $idx => $row) {
                $nonEmpty = array_filter($row, fn($v) => $v !== null && trim((string) $v) !== '');
                if (count($nonEmpty) >= 2) {
                    $headerRowIndex = $idx;
                    $headers = array_map(fn($h) => $this->normalizeHeader((string) $h), $row);
                    break;
                }
            }

            if ($headerRowIndex === null) {
                return [];
            }

            $records = [];
            for ($i = $headerRowIndex + 1; $i < count($rawRows); $i++) {
                $row = $rawRows[$i];
                if (!is_array($row)) {
                    continue;
                }

                $assoc = [];
                $hasValue = false;
                foreach ($headers as $colIdx => $key) {
                    if ($key === '') {
                        continue;
                    }
                    $val = $row[$colIdx] ?? null;
                    if ($val !== null && trim((string) $val) !== '') {
                        $hasValue = true;
                    }
                    $assoc[$key] = $val;
                }

                if ($hasValue) {
                    $records[] = $assoc;
                }
            }

            return $records;
        });
    }

    private function readXlsxViaZip(string $filePath): array
    {
        $zip = new ZipArchive();
        if ($zip->open($filePath) !== true) {
            return [];
        }

        $sharedStrings = [];
        $sharedXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($sharedXml !== false) {
            $sx = @simplexml_load_string($sharedXml);
            if ($sx && isset($sx->si)) {
                foreach ($sx->si as $si) {
                    $text = '';
                    if (isset($si->t)) {
                        $text .= (string) $si->t;
                    }
                    if (isset($si->r)) {
                        foreach ($si->r as $r) {
                            $text .= (string) ($r->t ?? '');
                        }
                    }
                    $sharedStrings[] = $text;
                }
            }
        }

        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();

        if ($sheetXml === false) {
            return [];
        }

        $xml = @simplexml_load_string($sheetXml);
        if (!$xml || !isset($xml->sheetData->row)) {
            return [];
        }

        $rows = [];
        foreach ($xml->sheetData->row as $rowNode) {
            $rowData = [];
            foreach ($rowNode->c as $cNode) {
                $cellRef = (string) ($cNode['r'] ?? '');
                $colIdx = $this->colRefToIndex($cellRef);
                $type = (string) ($cNode['t'] ?? '');
                $rawV = isset($cNode->v) ? (string) $cNode->v : '';

                if ($type === 's') {
                    $val = $sharedStrings[(int) $rawV] ?? '';
                } elseif ($type === 'inlineStr' && isset($cNode->is->t)) {
                    $val = (string) $cNode->is->t;
                } elseif ($type === 'b') {
                    $val = $rawV === '1';
                } else {
                    $val = is_numeric($rawV) ? (str_contains($rawV, '.') ? (float) $rawV : (int) $rawV) : $rawV;
                }

                if ($colIdx >= 0) {
                    $rowData[$colIdx] = $val;
                }
            }

            if (!empty($rowData)) {
                ksort($rowData);
                $maxIdx = max(array_keys($rowData));
                $dense = [];
                for ($k = 0; $k <= $maxIdx; $k++) {
                    $dense[] = $rowData[$k] ?? null;
                }
                $rows[] = $dense;
            }
        }

        return $rows;
    }

    private function colRefToIndex(string $cellRef): int
    {
        preg_match('/^([A-Z]+)/i', $cellRef, $m);
        if (empty($m[1])) {
            return -1;
        }
        $letters = strtoupper($m[1]);
        $index = 0;
        for ($i = 0; $i < strlen($letters); $i++) {
            $index = $index * 26 + (ord($letters[$i]) - 64);
        }
        return $index - 1;
    }

    private function normalizeHeader(string $header): string
    {
        $clean = strtolower(trim($header));
        $clean = preg_replace('/[^a-z0-9]+/', '_', $clean);
        return trim((string) $clean, '_');
    }

    private function pickValue(array $row, array $candidates)
    {
        foreach ($candidates as $cand) {
            $key = $this->normalizeHeader($cand);
            if (array_key_exists($key, $row) && $row[$key] !== null && $row[$key] !== '') {
                return $row[$key];
            }
        }
        return null;
    }

    private function parseNumber($val): float
    {
        if ($val === null || $val === '') {
            return 0.0;
        }
        if (is_int($val) || is_float($val)) {
            return (float) $val;
        }

        $s = trim((string) $val);
        $s = preg_replace('/[^\d,.\-]/', '', $s);

        if (str_contains($s, ',') && str_contains($s, '.')) {
            if (strrpos($s, ',') > strrpos($s, '.')) {
                $s = str_replace('.', '', $s);
                $s = str_replace(',', '.', $s);
            } else {
                $s = str_replace(',', '', $s);
            }
        } elseif (str_contains($s, ',')) {
            if (preg_match('/,\d{1,2}$/', $s)) {
                $s = str_replace(',', '.', $s);
            } else {
                $s = str_replace(',', '', $s);
            }
        }

        return is_numeric($s) ? (float) $s : 0.0;
    }

    private function extractYearMonth($dateVal, $monthVal, $yearVal): array
    {
        $year = is_numeric($yearVal) ? (int) $yearVal : 0;
        $month = is_numeric($monthVal) ? (int) $monthVal : 0;

        if ($monthVal !== null && !is_numeric($monthVal)) {
            $mMap = [
                'jan' => 1, 'january' => 1,
                'feb' => 2, 'february' => 2,
                'mar' => 3, 'march' => 3,
                'apr' => 4, 'april' => 4,
                'may' => 5, 'mei' => 5,
                'jun' => 6, 'june' => 6,
                'jul' => 7, 'july' => 7,
                'aug' => 8, 'agu' => 8, 'august' => 8, 'agustus' => 8,
                'sep' => 9, 'september' => 9,
                'oct' => 10, 'okt' => 10, 'october' => 10, 'oktober' => 10,
                'nov' => 11, 'november' => 11,
                'dec' => 12, 'des' => 12, 'december' => 12, 'desember' => 12,
            ];
            $key = strtolower(trim((string) $monthVal));
            $month = $mMap[$key] ?? 0;
        }

        if (($year === 0 || $month === 0) && $dateVal !== null && $dateVal !== '') {
            if (is_numeric($dateVal) && class_exists(ExcelDate::class)) {
                try {
                    $dt = ExcelDate::excelToDateTimeObject((float) $dateVal);
                    if ($year === 0) $year = (int) $dt->format('Y');
                    if ($month === 0) $month = (int) $dt->format('n');
                } catch (\Throwable $e) {
                }
            } else {
                $ts = strtotime((string) $dateVal);
                if ($ts !== false) {
                    if ($year === 0) $year = (int) date('Y', $ts);
                    if ($month === 0) $month = (int) date('n', $ts);
                }
            }
        }

        return [$year, $month];
    }

    private function buildPayload(Request $request): array
    {
        $year = (int) $request->input('year', now()->year);
        $month = (int) $request->input('month', now()->month);
        $factory = (string) $request->input('factory', 'All Factories');
        $classFilter = (string) $request->input('class', 'All Class');
        $typeFilter = (string) $request->input('type', 'All Types');

        $excelFile = $this->resolveExcelFile();
        $rows = $excelFile ? $this->loadExcelRows($excelFile) : [];

        $factories = ['All Factories'];
        $classes = ['All Class', 'Solid', 'Liquid'];
        $types = ['All Types', 'Fixed', 'Variable'];

        $monthlyActual = array_fill(1, 12, 0.0);
        $monthlyBudget = array_fill(1, 12, 0.0);
        $monthlyForecast = array_fill(1, 12, 0.0);

        $accountYtdActual = [];
        $accountYtdBudget = [];
        $classBudgetMap = ['Solid' => 0.0, 'Liquid' => 0.0];
        $typeExpenseMap = ['Fixed' => 0.0, 'Variable' => 0.0];

        $hasBudgetData = false;
        $hasForecastData = false;
        $totalSalesFromExcel = 0.0;

        $foundFactories = [];
        $foundClasses = [];
        $foundTypes = [];
        $foundYears = [];

        $ytdCutoff = $month > 0 ? $month : 12;

        foreach ($rows as $row) {
            $facVal = trim((string) ($this->pickValue($row, ['Factory', 'Plant', 'Pabrik']) ?? ''));
            if ($facVal !== '') {
                $foundFactories[] = $facVal;
            }

            $rawClass = strtolower(trim((string) ($this->pickValue($row, ['Class', 'Product Class', 'Product Type', 'Product Form', 'Form', 'Product']) ?? '')));
            $normClass = 'Solid';
            if (str_contains($rawClass, 'liquid')) {
                $normClass = 'Liquid';
            } elseif (str_contains($rawClass, 'solid')) {
                $normClass = 'Solid';
            } elseif ($rawClass !== '') {
                $normClass = ucfirst($rawClass);
            }
            if ($rawClass !== '') {
                $foundClasses[] = $normClass;
            }

            // Tambahkan 'CostType' (tanpa spasi) sesuai header Expense.xlsx
            $rawType = strtolower(trim((string) ($this->pickValue($row, ['CostType', 'Expense Type', 'Cost Type', 'Type', 'Tipe']) ?? '')));
            $normType = 'Fixed';
            if (str_contains($rawType, 'var')) {
                $normType = 'Variable';
            } elseif (str_contains($rawType, 'fix')) {
                $normType = 'Fixed';
            } elseif ($rawType !== '') {
                $normType = ucfirst($rawType);
            }
            if ($rawType !== '') {
                $foundTypes[] = $normType;
            }

            $dateVal = $this->pickValue($row, ['Expense Date', 'Date', 'Tanggal', 'Period', 'Periode']);
            $monthVal = $this->pickValue($row, ['Month', 'Bulan']);
            $yearVal = $this->pickValue($row, ['Year', 'Tahun']);
            [$rYear, $rMonth] = $this->extractYearMonth($dateVal, $monthVal, $yearVal);

            if ($rYear > 0) {
                $foundYears[] = $rYear;
            }

            if ($rYear > 0 && $rYear !== $year) {
                continue;
            }

            $salesVal = $this->parseNumber($this->pickValue($row, ['Sales', 'Total Sales', 'Sales Amount', 'Revenue']));
            if ($salesVal != 0.0 && ($rMonth === 0 || ($rMonth > 0 && $rMonth <= $ytdCutoff))) {
                $totalSalesFromExcel += $salesVal;
            }

            if ($factory !== '' && $factory !== 'All Factories' && $facVal !== '' && strcasecmp($facVal, $factory) !== 0) {
                continue;
            }

            if ($classFilter !== '' && $classFilter !== 'All Class' && strcasecmp($normClass, $classFilter) !== 0) {
                continue;
            }

            if ($typeFilter !== '' && $typeFilter !== 'All Types' && strcasecmp($normType, $typeFilter) !== 0) {
                continue;
            }
 
            // Prioritaskan 'Expense' sesuai kolom H di Expense.xlsx
            $actVal = $this->parseNumber($this->pickValue($row, ['Expense', 'Actual', 'YTD Actual', 'MTD Actual', 'Actual Expense', 'Actual Qty', 'Amount', 'Total']));
            $budVal = $this->parseNumber($this->pickValue($row, ['Budget', 'Full Year Budget', 'YTD Budget', 'MTD Budget', 'Budget Amount', 'Plan']));
            $fcVal = $this->parseNumber($this->pickValue($row, ['Forecast', 'Forecast Amount', 'Est', 'Estimate']));

            if ($budVal != 0.0) $hasBudgetData = true;
            if ($fcVal != 0.0) $hasForecastData = true;

            if ($rMonth >= 1 && $rMonth <= 12) {
                $monthlyActual[$rMonth] += $actVal;
                $monthlyBudget[$rMonth] += $budVal;
                $monthlyForecast[$rMonth] += $fcVal;
            }

            // Sinkronkan breakdown dengan cutoff YTD (bulan 1 s.d. bulan yang dipilih)
            if ($rMonth === 0 || ($rMonth >= 1 && $rMonth <= $ytdCutoff)) {
                $accName = trim((string) ($this->pickValue($row, ['CostName', 'Cost Name', 'Account', 'Account Name', 'Expense Account', 'Category', 'Akun']) ?? '')) ?: 'Others';
                $accountYtdActual[$accName] = ($accountYtdActual[$accName] ?? 0.0) + $actVal;
                $accountYtdBudget[$accName] = ($accountYtdBudget[$accName] ?? 0.0) + $budVal;

                $classBudgetMap[$normClass] = ($classBudgetMap[$normClass] ?? 0.0) + ($budVal != 0.0 ? $budVal : $actVal);
                $typeExpenseMap[$normType] = ($typeExpenseMap[$normType] ?? 0.0) + $actVal;
            }
        }

        if (!empty($foundFactories)) {
            $factories = array_values(array_unique(array_merge(['All Factories'], $foundFactories)));
        }
        if (!empty($foundClasses)) {
            $classes = array_values(array_unique(array_merge(['All Class'], $foundClasses)));
        }
        if (!empty($foundTypes)) {
            $types = array_values(array_unique(array_merge(['All Types'], $foundTypes)));
        }

        $years = !empty($foundYears)
            ? array_values(array_unique($foundYears))
            : [2024, 2025, 2026, 2027];
        sort($years);

        if (!$hasBudgetData) {
            for ($m = 1; $m <= 12; $m++) {
                $monthlyBudget[$m] = round($monthlyActual[$m] * 1.04, 2);
            }
            foreach ($accountYtdActual as $acc => $val) {
                $accountYtdBudget[$acc] = round($val * 1.04, 2);
            }
        }

        $mtdMonth = $month > 0 ? $month : (int) now()->month;
        if (!$hasForecastData) {
            for ($m = 1; $m <= 12; $m++) {
                if ($m >= $mtdMonth) {
                    $base = $monthlyActual[$m] != 0.0 ? $monthlyActual[$m] : ($monthlyBudget[$m] * 0.92);
                    $monthlyForecast[$m] = round($base, 2);
                } else {
                    $monthlyForecast[$m] = 0.0;
                }
            }
        }

        $ytdActual = 0.0;
        $ytdBudget = 0.0;
        for ($m = 1; $m <= $ytdCutoff; $m++) {
            $ytdActual += $monthlyActual[$m];
            $ytdBudget += $monthlyBudget[$m];
        }

        $mtdActual = $monthlyActual[$mtdMonth] ?? 0.0;
        $mtdBudget = $monthlyBudget[$mtdMonth] ?? 0.0;

        $ytdDiffPct = $ytdBudget != 0.0 ? round((($ytdActual - $ytdBudget) / $ytdBudget) * 100, 1) : 0.0;
        $ytdRatioPct = $ytdBudget != 0.0 ? round(($ytdActual / $ytdBudget) * 100, 1) : 0.0;

        $mtdDiffPct = $mtdBudget != 0.0 ? round((($mtdActual - $mtdBudget) / $mtdBudget) * 100, 1) : 0.0;
        $mtdRatioPct = $mtdBudget != 0.0 ? round(($mtdActual / $mtdBudget) * 100, 1) : 0.0;

        $hasSalesData = $totalSalesFromExcel > 0;
        $expenseSalesPct = $hasSalesData ? round(($ytdActual / $totalSalesFromExcel) * 100, 1) : 0.0;
        $budgetSalesPct = $hasSalesData ? round(($ytdBudget / $totalSalesFromExcel) * 100, 1) : 0.0;
        $salesDiffPts = round($expenseSalesPct - $budgetSalesPct, 1);
        $salesRatioPct = $budgetSalesPct > 0 ? round(($expenseSalesPct / $budgetSalesPct) * 100, 1) : 0.0;

        $ytdCumActual = [];
        $ytdCumBudget = [];
        $ytdCumForecast = [];
        $runAct = 0.0;
        $runBud = 0.0;
        $runFc = 0.0;
        for ($m = 1; $m <= 12; $m++) {
            $runAct += $monthlyActual[$m];
            $runBud += $monthlyBudget[$m];
            if ($m >= $mtdMonth) {
                $runFc = ($runFc != 0.0 ? $runFc : $runAct) + $monthlyForecast[$m];
                $ytdCumForecast[] = round($runFc, 2);
            } else {
                $ytdCumForecast[] = null;
            }
            $ytdCumActual[] = round($runAct, 2);
            $ytdCumBudget[] = round($runBud, 2);
        }

        arsort($accountYtdActual);
        $maxAccActual = !empty($accountYtdActual) ? max($accountYtdActual) : 1.0;
        $topAccounts = [];
        foreach (array_slice($accountYtdActual, 0, 10, true) as $accName => $actVal) {
            $topAccounts[] = [
                'account' => $accName,
                'actual' => $actVal,
                'budget' => $accountYtdBudget[$accName] ?? 0.0,
                'pct_total' => $ytdActual != 0.0 ? round(($actVal / $ytdActual) * 100, 1) : 0.0,
                'bar_width' => $maxAccActual > 0 ? min(100, max(0, round(($actVal / $maxAccActual) * 100, 1))) : 0.0,
            ];
        }

        $unfavorableList = [];
        foreach ($accountYtdActual as $accName => $actVal) {
            $budVal = $accountYtdBudget[$accName] ?? 0.0;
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
            'factory' => $factory,
            'classFilter' => $classFilter,
            'typeFilter' => $typeFilter,
            'years' => $years,
            'months' => $this->fullMonths,
            'shortMonths' => array_values($this->shortMonths),
            'mtdMonthLabel' => strtoupper($this->shortMonths[$mtdMonth] ?? 'DES'),
            'factories' => $factories,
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

            'monthlyActual' => array_values($monthlyActual),
            'monthlyBudget' => array_values($monthlyBudget),
            'monthlyForecast' => array_values($monthlyForecast),

            'ytdCumActual' => $ytdCumActual,
            'ytdCumBudget' => $ytdCumBudget,
            'ytdCumForecast' => $ytdCumForecast,

            'topAccounts' => $topAccounts,
            'topUnfavorable' => $topUnfavorable,

            'byAccount' => $this->formatBreakdown($accountYtdActual, $ytdActual),
            'byClass' => $this->formatBreakdown($classBudgetMap, $totalClassBudget),
            'totalClassBudget' => $totalClassBudget,
            'byType' => $this->formatBreakdown($typeExpenseMap, $totalTypeExpense),
            'totalTypeExpense' => $totalTypeExpense,

            'excelFileFound' => $excelFile !== null,
            'excelFilePath' => $excelFile ?? self::EXCEL_PATH,
        ];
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
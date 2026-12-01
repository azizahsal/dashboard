<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

/**
 * Mirrors the .xlsx exports in EXCEL_SYNC_PATH into MySQL. Replaces the previous MS Access (ODBC)
 * source — the Excel files are lighter to read and don't need the Access ODBC driver installed.
 *
 * Each table is refreshed with DELETE + chunked INSERT wrapped in one transaction (instead of a
 * TRUNCATE, and instead of the old whereNotIn(...)->delete() + upsert()) so a concurrent dashboard
 * request never sees a momentarily-empty table, and we never build a giant "WHERE id NOT IN (...)"
 * list for tables with tens of thousands of rows.
 */
class ExcelToMysqlSyncService
{
    private string $excelDir;

    private const CHUNK_SIZE = 1000;

    private array $tables = [
        'Budget' => [
            'file' => 'Budget.xlsx',
            'mysql_table' => 'tb_budget',
            'unique_key' => 'id_budget',
            'columns' => [
                0 => 'id_budget', 1 => 'Year', 2 => 'Month',
                3 => 'Class', 4 => 'Category', 5 => 'Bud_qty',
                6 => 'Bud_amnt', 7 => 'Bud_gm', 8 => 'Bud_gm_precent',
                9 => 'CustomerCode', 10 => 'CustomerName', 11 => 'Sales',
            ],
            'date_columns' => [],
            'timestamps' => false,
        ],
        'Sales' => [
            'file' => 'Sales.xlsx',
            'mysql_table' => 'tb_sales',
            'unique_key' => 'id_sales',
            'columns' => [
                0 => 'id_sales', 1 => 'Year', 2 => 'Month',
                3 => 'Class', 4 => 'Category', 5 => 'Sls_Qty',
                6 => 'Sls_Amnt', 7 => 'Sls_GM', 8 => 'Sls_GM_percent',
                9 => 'CustomerCode', 10 => 'CustomerName',
                11 => 'ProductCode', 12 => 'ProductName',
            ],
            'date_columns' => [],
            'timestamps' => true,
        ],
        'Production' => [
            'file' => 'Production.xlsx',
            'mysql_table' => 'tb_production',
            'unique_key' => 'id_production',
            'columns' => [
                0 => 'id_production', 1 => 'ScheduleDate', 2 => 'Factory',
                3 => 'MachineName', 4 => 'Form', 5 => 'Type',
                6 => 'ProductCode', 7 => 'ProductName', 8 => 'Batch',
                9 => 'TargetQty', 10 => 'ResultQty', 11 => 'FGCat',
                12 => 'Yield_precent', 13 => 'Flag', 14 => 'RMUse', 15 => 'FGResult',
            ],
            'date_columns' => ['ScheduleDate'],
            'timestamps' => true,
        ],
        'Inventory' => [
            'file' => 'Inventory.xlsx',
            'mysql_table' => 'tb_inventory',
            'unique_key' => 'id_inventory',
            'columns' => [
                0 => 'id_inventory', 1 => 'StockDate', 2 => 'InDate',
                3 => 'Form', 4 => 'Type', 5 => 'Criteria',
                6 => 'ProductCode', 7 => 'ProductName', 8 => 'FGCat',
                9 => 'BatchNo', 10 => 'Unit', 11 => 'Sloc',
                12 => 'Price', 13 => 'Quantity', 14 => 'Amount',
                15 => 'Expired', 16 => 'Scenario',
            ],
            // Expired holds a status flag ("EXPIRED" / blank), not a date — don't convert it.
            'date_columns' => ['StockDate', 'InDate'],
            'timestamps' => false,
        ],
        'Daily' => [
            'file' => 'Daily.xlsx',
            'mysql_table' => 'tb_daily',
            'unique_key' => 'id_daily',
            'columns' => [
                0 => 'id_daily', 1 => 'Dates', 2 => 'Production',
                3 => 'Sales', 4 => 'Form', 5 => 'Type',
            ],
            'date_columns' => ['Dates'],
            'timestamps' => false,
        ],
        'Remain' => [
            'file' => 'Remain.xlsx',
            'mysql_table' => 'tb_remain',
            'unique_key' => 'id_remain',
            'columns' => [
                0 => 'id_remain', 1 => 'PODate', 2 => 'DateDlv',
                3 => 'Year', 4 => 'Month', 5 => 'Class',
                6 => 'Category', 7 => 'PONumber', 8 => 'CustomerCode',
                9 => 'CustomerName', 10 => 'ProductCode', 11 => 'ProductName',
                12 => 'OrderQty', 13 => 'RemainQty', 14 => 'RemainAmount',
                15 => 'RemainGM', 16 => 'TotalRemain', 17 => 'StockQty', 18 => 'ShortQty',
            ],
            'date_columns' => ['PODate', 'DateDlv'],
            'timestamps' => true,
        ],
        'MonthlyStock' => [
            'file' => 'MonthlyStock.xlsx',
            'mysql_table' => 'tb_monthlystock',
            'unique_key' => 'id_monthlystock',
            'columns' => [
                0 => 'id_monthlystock', 1 => 'Date', 2 => 'Year',
                3 => 'Month', 4 => 'Form', 5 => 'Type',
                6 => 'MaterialCode', 7 => 'MaterialName', 8 => 'Unit',
                9 => 'StockQty', 10 => 'StockValue', 11 => 'SLoc',
            ],
            'date_columns' => ['Date'],
            'timestamps' => false,
        ],
        'RMLevel' => [
            'file' => 'RMlevel.xlsx',
            'mysql_table' => 'tb_rmlevel',
            'columns' => [
                0 => 'Date', 1 => 'Form', 2 => 'Type',
                3 => 'ProductCode', 4 => 'MaterialName', 5 => 'Unit',
                6 => 'Stock', 7 => 'MinUse', 8 => 'MaxUse',
                9 => 'AvgUse', 10 => 'Reserved', 11 => 'OS',
            ],
            'date_columns' => ['Date'],
            'timestamps' => false,
        ],
    ];

    public function __construct()
    {
        $this->excelDir = rtrim(env('EXCEL_SYNC_PATH', 'D:\\Data'), '\\/');
    }

    private function sanitizeValue($value)
    {
        if ($value === null || !is_string($value)) {
            return $value;
        }
        $value = trim($value);
        if ($value === '') {
            return null;
        }
        try {
            $encoding = mb_detect_encoding($value, ['UTF-8', 'Windows-1252', 'ISO-8859-1'], true);
            if ($encoding && $encoding !== 'UTF-8') {
                $value = mb_convert_encoding($value, 'UTF-8', $encoding);
            }
            $cleaned = iconv('UTF-8', 'UTF-8//IGNORE', $value);
            $cleaned = preg_replace('/[\x00-\x1F\x7F\xA0]/u', ' ', $cleaned);
            $cleaned = preg_replace('/\s+/', ' ', $cleaned);
            return trim($cleaned);
        } catch (\Throwable $e) {
            return trim(preg_replace('/[^\x20-\x7E\x80-\xFF]/', '', $value));
        }
    }

    private function excelDateToYmd($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }
        if (is_numeric($value)) {
            try {
                return ExcelDate::excelToDateTimeObject((float) $value)->format('Y-m-d');
            } catch (\Throwable $e) {
                return null;
            }
        }
        $ts = strtotime((string) $value);
        return $ts ? date('Y-m-d', $ts) : null;
    }

    public function syncAll(bool $force = false): array
    {
        $results = [];
        foreach (array_keys($this->tables) as $table) {
            try {
                $results[$table] = $this->syncTable($table, $force);
            } catch (\Throwable $e) {
                Log::error("❌ Failed to sync table: {$table}", ['error' => $e->getMessage()]);
                $results[$table] = [
                    'success' => false,
                    'error' => $e->getMessage(),
                    'processed' => 0,
                ];
            }
        }
        return $results;
    }

    /**
     * Re-parsing and re-inserting every table on every run (the scheduler ticks every minute) is
     * wasted work when nobody has re-exported that file since the last sync — so unless $force is
     * set, a table whose .xlsx mtime hasn't changed since its last successful sync is skipped.
     * The manual "Sync now" button in the UI passes force=true to bypass this.
     */
    public function syncTable(string $tableName, bool $force = false): array
    {
        if (!isset($this->tables[$tableName])) {
            throw new \Exception("Table {$tableName} not found in mapping");
        }

        $startTime = microtime(true);
        $config = $this->tables[$tableName];
        $path = $this->excelDir . DIRECTORY_SEPARATOR . $config['file'];

        if (!file_exists($path)) {
            throw new \Exception("Excel file not found: {$path}");
        }

        $mtime = filemtime($path);
        $mtimeCacheKey = "excel_sync:mtime:{$tableName}";

        if (!$force && $mtime !== false && Cache::get($mtimeCacheKey) === $mtime) {
            return [
                'success' => true,
                'table' => $tableName,
                'skipped' => true,
                'processed' => 0,
                'duration' => 0,
            ];
        }

        Log::info("🚀 SYNC STARTED: {$tableName}", ['file' => $path]);

        $rows = $this->readRows($path, $config);

        Log::info("📊 Rows read from Excel", ['table' => $tableName, 'rows' => count($rows)]);

        $mysqlTable = $config['mysql_table'];
        $processed  = 0;

        DB::connection()->disableQueryLog();

        // readRows() already deduplicated by unique key (last row wins), so a plain INSERT is safe
        // and avoids the ON DUPLICATE KEY UPDATE overhead upsert() would add on every single row.
        DB::transaction(function () use ($rows, $mysqlTable, &$processed) {
            DB::table($mysqlTable)->delete();

            foreach (array_chunk($rows, self::CHUNK_SIZE) as $chunk) {
                DB::table($mysqlTable)->insert($chunk);
                $processed += count($chunk);
            }
        });

        if ($mtime !== false) {
            Cache::forever($mtimeCacheKey, $mtime);
        }

        $duration = round(microtime(true) - $startTime, 2);
        Log::info("✅ SYNC COMPLETED: {$tableName}", [
            'inserted' => $processed, 'duration' => "{$duration}s",
        ]);

        return [
            'success' => true,
            'table' => $tableName,
            'deleted' => 0,
            'processed' => $processed,
            'duration' => $duration,
        ];
    }

    private function readRows(string $path, array $config): array
    {
        $reader = IOFactory::createReaderForFile($path);
        $reader->setReadDataOnly(true);
        $spreadsheet = $reader->load($path);
        $sheet = $spreadsheet->getActiveSheet();

        $highestRow = $sheet->getHighestDataRow();
        $lastColIndex = max(array_keys($config['columns']));
        $highestCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($lastColIndex + 1);

        $raw = $highestRow > 1
            ? $sheet->rangeToArray("A2:{$highestCol}{$highestRow}", null, true, false, false)
            : [];

        $spreadsheet->disconnectWorksheets();
        unset($spreadsheet, $reader);

        // Keyed by the unique-key column (when the table has one) instead of a plain list, so a
        // duplicate id later in the file overwrites the earlier one — same "last one wins" result
        // as upsert() would give, but resolved here in PHP so we can do a plain fast INSERT instead
        // of paying MySQL's ON DUPLICATE KEY UPDATE cost on every single row.
        $rows = [];
        $now = now();
        $uniqueKey = $config['unique_key'] ?? null;

        foreach ($raw as $rawRow) {
            // A completely blank row (common as a trailing row in exports) has no unique key value.
            if ($rawRow[0] === null || $rawRow[0] === '') {
                continue;
            }

            $mapped = [];
            foreach ($config['columns'] as $index => $column) {
                $value = $rawRow[$index] ?? null;
                $mapped[$column] = in_array($column, $config['date_columns'], true)
                    ? $this->excelDateToYmd($value)
                    : $this->sanitizeValue($value);
            }

            if ($config['timestamps']) {
                $mapped['created_at'] = $now;
                $mapped['updated_at'] = $now;
            }

            if ($uniqueKey) {
                $rows[$mapped[$uniqueKey]] = $mapped;
            } else {
                $rows[] = $mapped;
            }
        }

        return array_values($rows);
    }
}

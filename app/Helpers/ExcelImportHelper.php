<?php

namespace App\Helpers;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class ExcelImportHelper
{
    public static function importExcelUnique(string $filePath, string $table, string $sheetName = null)
    {
        $uniqueColumns = [
            'tb_budget'         => 'id_budget',
            'tb_daily'          => 'id_daily',
            'tb_inventory'      => 'id_inventory',
            'tb_production'     => 'id_production',
            'tb_remain'         => 'id_remain',
            'tb_sales'          => 'id_sales',
            'tb_monthlystock'   => 'id_monthlystock',
            'tb_expanse'        => null,
            'tb_expense_budget' => null,
        ];

        $columnMappings = [
            'tb_budget' => [
                0 => 'id_budget',
                1 => 'Year',
                2 => 'Month',
                3 => 'Class',
                4 => 'Category',
                5 => 'Bud_qty',
                6 => 'Bud_amnt',
                7 => 'Bud_gm',
                8 => 'Bud_gm_precent',
                9 => 'CustomerCode',
                10 => 'CustomerName',
                11 => 'Sales',
            ],
            'tb_daily' => [
                0 => 'id_daily',
                1 => 'Dates',
                2 => 'Production',
                3 => 'Sales',
                4 => 'Form',
                5 => 'Type',
            ],
            'tb_inventory' => [
                0 => 'id_inventory',
                1 => 'StockDate',
                2 => 'InDate',
                3 => 'Form',
                4 => 'Type',
                5 => 'Criteria',
                6 => 'ProductCode',
                7 => 'ProductName',
                8 => 'FGCat',
                9 => 'BatchNo',
                10 => 'Unit',
                11 => 'Sloc',
                12 => 'Price',
                13 => 'Quantity',
                14 => 'Amount',
                15 => 'Expired',
                16 => 'Scenario',
            ],
            'tb_production' => [
                0 => 'id_production',
                1 => 'ScheduleDate',
                2 => 'Factory',
                3 => 'MachineName',
                4 => 'Form',
                5 => 'Type',
                6 => 'ProductCode',
                7 => 'ProductName',
                8 => 'Batch',
                9 => 'TargetQty',
                10 => 'ResultQty',
                11 => 'FGCat',
                12 => 'Yield_precent',
                13 => 'Flag',
            ],
            'tb_remain' => [
                0 => 'id_remain',
                1 => 'PODate',
                2 => 'DateDlv',
                3 => 'Year',
                4 => 'Month',
                5 => 'Class',
                6 => 'Category',
                7 => 'PONumber',
                8 => 'CustomerCode',
                9 => 'CustomerName',
                10 => 'ProductCode',
                11 => 'ProductName',
                12 => 'OrderQty',
                13 => 'RemainQty',
                14 => 'RemainAmount',
                15 => 'RemainGM',
                16 => 'TotalRemain',
                17 => 'StockQty',
                18 => 'ShortQty',
            ],
            'tb_sales' => [
                0 => 'id_sales',
                1 => 'Year',
                2 => 'Month',
                3 => 'Class',
                4 => 'Category',
                5 => 'Sls_Qty',
                6 => 'Sls_Amnt',
                7 => 'Sls_GM',
                8 => 'Sls_GM_percent',
                9 => 'CustomerCode',
                10 => 'CustomerName',
            ],
            'tb_monthlystock' => [
                0 => 'id_monthlystock',
                1 => 'Date',
                2 => 'Year',
                3 => 'Month',
                4 => 'Form',
                5 => 'Type',
                6 => 'MaterialCode',
                7 => 'MaterialName',
                8 => 'Unit',
                9 => 'StockQty',
                10 => 'StockValue',
            ],
            // Struktur Expense.xlsx: [0] ID | [1] Year | [2] Month | [3] Class | [4] CostType | [5] CostCode | [6] CostName | [7] Budget | [8] Expense
            'tb_expanse' => [
                0 => 'id_ref',
                1 => 'year',
                2 => 'month',
                3 => 'class',
                4 => 'cost_type',
                5 => 'cost_code',
                6 => 'cost_name',
                7 => 'budget',
                8 => 'expense',
            ],
            'tb_expense_budget' => [
                0 => 'year',
                1 => 'month',
                2 => 'source',
                3 => 'expense_type',
                4 => 'account_code',
                5 => 'account_name',
                6 => 'class',
                7 => 'amount_idr',
            ],
        ];

        if (!array_key_exists($table, $uniqueColumns)) {
            throw new \Exception("Tidak ada konfigurasi kolom unik untuk tabel $table");
        }

        if (!isset($columnMappings[$table])) {
            throw new \Exception("Tidak ada mapping kolom untuk tabel $table");
        }

        $uniqueIdColumn = $uniqueColumns[$table];
        $mapping = $columnMappings[$table];

        $reader = IOFactory::createReaderForFile($filePath);
        $reader->setReadDataOnly(true);
        $spreadsheet = $reader->load($filePath);

        $targetSheet = $sheetName;
        if ($table === 'tb_expanse') {
            if ($targetSheet && $spreadsheet->sheetNameExists($targetSheet)) {
                $sheet = $spreadsheet->getSheetByName($targetSheet);
            } elseif ($spreadsheet->sheetNameExists('Expense')) {
                $sheet = $spreadsheet->getSheetByName('Expense');
            } elseif ($spreadsheet->sheetNameExists('Expanse')) {
                $sheet = $spreadsheet->getSheetByName('Expanse');
            } else {
                $sheet = $spreadsheet->getActiveSheet();
            }
        } else {
            $sheet = $sheetName ? $spreadsheet->getSheetByName($sheetName) : $spreadsheet->getActiveSheet();
        }

        if (!$sheet) {
            throw new \Exception("Sheet tidak ditemukan");
        }

        $rows = $sheet->toArray(null, true, true, false);

        Log::info("📊 EXCEL LOADED", [
            'total_rows_including_header' => count($rows),
            'sheet_name' => $sheet->getTitle(),
            'table' => $table,
        ]);

        array_shift($rows);

        Log::info("📊 AFTER SKIP HEADER", [
            'total_data_rows' => count($rows),
        ]);

        $columnsInfo = DB::select(
            "SELECT column_name, data_type
             FROM information_schema.columns
             WHERE table_schema = ? AND table_name = ?",
            [DB::getDatabaseName(), $table]
        );

        $dbColumns = [];
        $dateColumns = [];
        foreach ($columnsInfo as $col) {
            $colName = $col->column_name;
            $dbColumns[] = $colName;
            if (in_array(strtolower($col->data_type), ['date', 'datetime', 'timestamp'])) {
                $dateColumns[] = $colName;
            }
        }

        if (in_array($table, ['tb_expanse', 'tb_expense_budget'], true)) {
            return self::importExpenseTable($table, $rows, $mapping, $dbColumns, $dateColumns);
        }

        $processedCount = 0;
        $skippedCount = 0;
        $errorCount = 0;
        $skippedRows = [];
        $errorRows = [];

        foreach ($rows as $rowNumber => $row) {
            $excelRowNumber = $rowNumber + 2;

            try {
                $isCompletelyEmpty = true;
                foreach ($row as $cell) {
                    if ($cell !== null && trim((string) $cell) !== '') {
                        $isCompletelyEmpty = false;
                        break;
                    }
                }

                if ($isCompletelyEmpty) {
                    $skippedCount++;
                    Log::info("⏭️ SKIPPED - Row completely empty", ['excel_row' => $excelRowNumber]);
                    continue;
                }

                $rowData = [];
                foreach ($mapping as $excelIndex => $dbColumn) {
                    $cellValue = $row[$excelIndex] ?? null;
                    $rowData[$dbColumn] = self::processCell($cellValue, $dbColumn, $dateColumns);
                }

                $uniqueIdValue = $row[0] ?? null;
                if ($uniqueIdValue !== null && $uniqueIdValue !== '') {
                    $uniqueIdValue = trim((string) $uniqueIdValue);
                }

                if ($uniqueIdValue === null || $uniqueIdValue === '') {
                    $skippedCount++;
                    Log::warning("⏭️ SKIPPED - ID is null/empty", [
                        'excel_row' => $excelRowNumber,
                        'raw_id' => $row[0] ?? 'NULL',
                    ]);
                    $skippedRows[] = [
                        'excel_row' => $excelRowNumber,
                        'id' => 'NULL_OR_EMPTY',
                        'reason' => 'ID is null or empty string',
                    ];
                    continue;
                }

                $rowData[$uniqueIdColumn] = $uniqueIdValue;
                $rowDataFiltered = array_intersect_key($rowData, array_flip($dbColumns));

                $exists = DB::table($table)
                    ->where($uniqueIdColumn, $uniqueIdValue)
                    ->exists();

                if ($exists) {
                    $setParts = [];
                    $bindings = [];

                    foreach ($rowDataFiltered as $column => $value) {
                        if ($column === $uniqueIdColumn) {
                            continue;
                        }

                        if ($value === null) {
                            $setParts[] = "`$column` = NULL";
                        } else {
                            $setParts[] = "`$column` = ?";
                            $bindings[] = $value;
                        }
                    }

                    if (!empty($setParts)) {
                        $sql = "UPDATE `$table` SET " . implode(', ', $setParts)
                             . " WHERE `$uniqueIdColumn` = ?";
                        $bindings[] = $uniqueIdValue;

                        DB::update($sql, $bindings);
                        $processedCount++;

                        Log::info("✏️ UPDATED", ['excel_row' => $excelRowNumber, 'id' => $uniqueIdValue]);
                    }
                } else {
                    DB::table($table)->insert($rowDataFiltered);
                    $processedCount++;

                    Log::info("✅ INSERTED", ['excel_row' => $excelRowNumber, 'id' => $uniqueIdValue]);
                }
            } catch (\Exception $e) {
                $errorCount++;
                Log::error("❌ ERROR", [
                    'excel_row' => $excelRowNumber,
                    'id' => $row[0] ?? 'UNKNOWN',
                    'error' => $e->getMessage(),
                ]);
                $errorRows[] = [
                    'excel_row' => $excelRowNumber,
                    'id' => $row[0] ?? 'UNKNOWN',
                    'error' => $e->getMessage(),
                ];
            }
        }

        Log::info("======================================================================");
        Log::info("📊 IMPORT SUMMARY FOR: $table");
        Log::info("Total rows in Excel (after header): " . count($rows));
        Log::info("✅ Processed: $processedCount");
        Log::info("⏭️  Skipped: $skippedCount");
        Log::info("❌ Errors: $errorCount");
        Log::info("======================================================================");

        return [
            'success' => true,
            'table' => $table,
            'processed' => $processedCount,
            'skipped' => $skippedCount,
            'errors' => $errorCount,
            'total_rows' => count($rows),
            'skipped_rows' => $skippedRows,
            'error_rows' => $errorRows,
        ];
    }

    private static function importExpenseTable(
        string $table,
        array $rows,
        array $mapping,
        array $dbColumns,
        array $dateColumns
    ): array {
        $preparedExpanseRows = [];
        $preparedBudgetRows = [];
        $skippedCount = 0;
        $errorCount = 0;
        $skippedRows = [];
        $errorRows = [];
        $yearsToRefresh = [];
        $now = now()->format('Y-m-d H:i:s');

        $budgetColumnsInfo = DB::select(
            "SELECT column_name FROM information_schema.columns WHERE table_schema = ? AND table_name = 'tb_expense_budget'",
            [DB::getDatabaseName()]
        );
        $budgetDbColumns = array_map(fn($c) => $c->column_name, $budgetColumnsInfo);

        foreach ($rows as $rowNumber => $row) {
            $excelRowNumber = $rowNumber + 2;

            try {
                $isCompletelyEmpty = true;
                foreach ($row as $cell) {
                    if ($cell !== null && trim((string) $cell) !== '') {
                        $isCompletelyEmpty = false;
                        break;
                    }
                }

                if ($isCompletelyEmpty) {
                    $skippedCount++;
                    continue;
                }

                $rawAssoc = [];
                foreach ($mapping as $excelIndex => $dbColumn) {
                    $cellValue = $row[$excelIndex] ?? null;
                    $rawAssoc[$dbColumn] = self::processCell($cellValue, $dbColumn, $dateColumns);
                }

                if ($table === 'tb_expanse') {
                    $yr = (int) ($rawAssoc['year'] ?? 0);
                    $mth = (int) ($rawAssoc['month'] ?? 0);
                    $extId = trim((string) ($rawAssoc['id_ref'] ?? ''));

                    if ($yr <= 0) {
                        $skippedCount++;
                        $skippedRows[] = [
                            'excel_row' => $excelRowNumber,
                            'id' => $extId ?: 'NO_YEAR',
                            'reason' => 'Kolom Year kosong atau tidak valid',
                        ];
                        continue;
                    }

                    if ($mth < 1 || $mth > 12) {
                        $mth = 1;
                    }

                    $classVal = trim((string) ($rawAssoc['class'] ?? ''));
                    $costTypeVal = trim((string) ($rawAssoc['cost_type'] ?? ''));
                    $costCodeVal = trim((string) ($rawAssoc['cost_code'] ?? ''));
                    $costNameVal = trim((string) ($rawAssoc['cost_name'] ?? ''));
                    $budgetVal = self::parseFloatVal($rawAssoc['budget'] ?? 0);
                    $expenseVal = self::parseFloatVal($rawAssoc['expense'] ?? 0);

                    $dateVal = sprintf('%04d-%02d-01', $yr, $mth);
                    $yearsToRefresh[$yr] = true;

                    $expRow = [
                        'date'           => $dateVal,
                        'cost_center'    => null,
                        'cost_center_name' => null,
                        'cost_elmt'      => $costCodeVal !== '' ? $costCodeVal : null,
                        'cost_elmt_name' => $costNameVal !== '' ? $costNameVal : null,
                        'pay_to'         => null,
                        'code_acc'       => null,
                        'code_own'       => null,
                        'code_form'      => $classVal !== '' ? $classVal : null,
                        'value'          => $expenseVal,
                        'department'     => $costTypeVal !== '' ? $costTypeVal : null,
                    ];

                    if (in_array('created_at', $dbColumns, true)) {
                        $expRow['created_at'] = $now;
                    }
                    if (in_array('updated_at', $dbColumns, true)) {
                        $expRow['updated_at'] = $now;
                    }

                    $preparedExpanseRows[] = array_intersect_key($expRow, array_flip($dbColumns));

                    if (!empty($budgetDbColumns)) {
                        $budRow = [
                            'year'         => $yr,
                            'month'        => $mth,
                            'source'       => 'budget',
                            'expense_type' => $costTypeVal !== '' ? $costTypeVal : null,
                            'account_code' => $costCodeVal !== '' ? $costCodeVal : ($extId !== '' ? $extId : '0'),
                            'account_name' => $costNameVal !== '' ? $costNameVal : 'Others',
                            'class'        => $classVal !== '' ? $classVal : null,
                            'amount_idr'   => $budgetVal,
                        ];

                        if (in_array('created_at', $budgetDbColumns, true)) {
                            $budRow['created_at'] = $now;
                        }
                        if (in_array('updated_at', $budgetDbColumns, true)) {
                            $budRow['updated_at'] = $now;
                        }

                        $preparedBudgetRows[] = array_intersect_key($budRow, array_flip($budgetDbColumns));
                    }
                } elseif ($table === 'tb_expense_budget') {
                    $yr = (int) ($rawAssoc['year'] ?? 0);
                    $mth = (int) ($rawAssoc['month'] ?? 0);
                    $accCode = trim((string) ($rawAssoc['account_code'] ?? ''));

                    if ($yr <= 0 || $mth < 1 || $mth > 12 || $accCode === '') {
                        $skippedCount++;
                        $skippedRows[] = [
                            'excel_row' => $excelRowNumber,
                            'id' => $accCode ?: 'INVALID_PERIOD_OR_ACCOUNT',
                            'reason' => 'year, month, atau account_code tidak valid',
                        ];
                        continue;
                    }

                    $src = strtolower(trim((string) ($rawAssoc['source'] ?? 'budget')));
                    $budRow = [
                        'year'         => $yr,
                        'month'        => $mth,
                        'source'       => in_array($src, ['budget', 'forecast'], true) ? $src : 'budget',
                        'expense_type' => trim((string) ($rawAssoc['expense_type'] ?? '')) ?: null,
                        'account_code' => $accCode,
                        'account_name' => trim((string) ($rawAssoc['account_name'] ?? '')) ?: 'Others',
                        'class'        => trim((string) ($rawAssoc['class'] ?? '')) ?: null,
                        'amount_idr'   => self::parseFloatVal($rawAssoc['amount_idr'] ?? 0),
                    ];

                    if (in_array('created_at', $dbColumns, true)) {
                        $budRow['created_at'] = $now;
                    }
                    if (in_array('updated_at', $dbColumns, true)) {
                        $budRow['updated_at'] = $now;
                    }

                    $preparedBudgetRows[] = array_intersect_key($budRow, array_flip($dbColumns));
                    $yearsToRefresh[$yr] = true;
                }
            } catch (\Exception $e) {
                $errorCount++;
                Log::error("❌ EXPENSE IMPORT ERROR", [
                    'table' => $table,
                    'excel_row' => $excelRowNumber,
                    'error' => $e->getMessage(),
                ]);
                $errorRows[] = [
                    'excel_row' => $excelRowNumber,
                    'id' => $row[0] ?? 'UNKNOWN',
                    'error' => $e->getMessage(),
                ];
            }
        }

        $processedCount = 0;

        DB::transaction(function () use (
            $table,
            $preparedExpanseRows,
            $preparedBudgetRows,
            $yearsToRefresh,
            &$processedCount
        ) {
            $years = array_keys($yearsToRefresh);

            if ($table === 'tb_expanse') {
                if (!empty($years)) {
                    DB::table('tb_expanse')->whereIn(DB::raw('YEAR(`date`)'), $years)->delete();
                    DB::table('tb_expense_budget')->whereIn('year', $years)->delete();
                } else {
                    DB::table('tb_expanse')->delete();
                    DB::table('tb_expense_budget')->delete();
                }

                foreach (array_chunk($preparedExpanseRows, 500) as $chunk) {
                    DB::table('tb_expanse')->insert($chunk);
                    $processedCount += count($chunk);
                }

                foreach (array_chunk($preparedBudgetRows, 500) as $chunk) {
                    DB::table('tb_expense_budget')->insert($chunk);
                }
            } elseif ($table === 'tb_expense_budget') {
                if (!empty($years)) {
                    DB::table('tb_expense_budget')->whereIn('year', $years)->delete();
                } else {
                    DB::table('tb_expense_budget')->delete();
                }

                foreach (array_chunk($preparedBudgetRows, 500) as $chunk) {
                    DB::table('tb_expense_budget')->insert($chunk);
                    $processedCount += count($chunk);
                }
            }
        });

        Log::info("======================================================================");
        Log::info("📊 EXPENSE IMPORT SUMMARY FOR: $table");
        Log::info("Total rows in Excel (after header): " . count($rows));
        Log::info("✅ Processed: $processedCount");
        Log::info("⏭️  Skipped: $skippedCount");
        Log::info("❌ Errors: $errorCount");
        Log::info("======================================================================");

        return [
            'success' => true,
            'table' => $table,
            'processed' => $processedCount,
            'skipped' => $skippedCount,
            'errors' => $errorCount,
            'total_rows' => count($rows),
            'skipped_rows' => $skippedRows,
            'error_rows' => $errorRows,
        ];
    }

    private static function parseFloatVal($val): float
    {
        if ($val === null || $val === '') {
            return 0.0;
        }
        if (is_int($val) || is_float($val)) {
            return (float) $val;
        }
        if (is_numeric($val)) {
            return (float) $val;
        }

        $str = trim((string) $val);
        $clean = preg_replace('/[^\d,.\-eE+]/', '', $str) ?? '0';

        if (str_contains($clean, ',') && str_contains($clean, '.')) {
            $clean = strrpos($clean, ',') > strrpos($clean, '.')
                ? str_replace(',', '.', str_replace('.', '', $clean))
                : str_replace(',', '', $clean);
        } elseif (str_contains($clean, ',')) {
            if (preg_match('/[eE][+\-]?\d+$/', $clean) || preg_match('/,\d{1,3}$/', $clean)) {
                $clean = str_replace(',', '.', $clean);
            } else {
                $clean = str_replace(',', '', $clean);
            }
        }

        return is_numeric($clean) ? (float) $clean : 0.0;
    }

    private static function processCell($cellValue, string $dbColumn, array $dateColumns)
    {
        if ($cellValue !== null) {
            $cellValue = trim((string) $cellValue);
        }

        if (in_array($dbColumn, $dateColumns)) {
            if ($cellValue === null || $cellValue === '' || $cellValue === '0' || $cellValue === 0) {
                return null;
            }

            if (is_numeric($cellValue)) {
                try {
                    return ExcelDate::excelToDateTimeObject($cellValue)->format('Y-m-d');
                } catch (\Exception $e) {
                    return null;
                }
            }

            try {
                return Carbon::parse($cellValue)->format('Y-m-d');
            } catch (\Exception $e) {
                return null;
            }
        }

        if ($cellValue === null || $cellValue === '') {
            return null;
        }

        $numericColumns = ['budget', 'expense', 'value', 'amount_idr', 'year', 'month'];
        if (in_array($dbColumn, $numericColumns, true)) {
            $floatVal = self::parseFloatVal($cellValue);
            if (in_array($dbColumn, ['year', 'month'], true)) {
                return (int) round($floatVal);
            }
            return $floatVal;
        }

        if (is_numeric($cellValue)) {
            return strpos($cellValue, '.') !== false
                ? (float) $cellValue
                : (int) $cellValue;
        }

        return $cellValue;
    }

    public static function excelDate($value)
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_numeric($value)) {
            try {
                return ExcelDate::excelToDateTimeObject($value)->format('d-m-Y');
            } catch (\Exception $e) {
                return null;
            }
        }

        try {
            return Carbon::parse($value)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }
}
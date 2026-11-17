<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use Carbon\Carbon;

class ExcelImportHelper
{
    public static function importExcelUnique(string $filePath, string $table, string $sheetName = null)
    {
        $uniqueColumns = [
            'tb_budget'     => 'id_budget',
            'tb_daily'      => 'id_daily',
            'tb_inventory'  => 'id_inventory',
            'tb_production' => 'id_production',
            'tb_remain'     => 'id_remain',
            'tb_sales'      => 'id_sales',
            'tb_monthlystock' => 'id_monthlystock',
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
                10 => 'CustomerName'
            ],
            'tb_monthlystock' => [
                0  => 'id_monthlystock',
                1  => 'Date',
                2  => 'Year',
                3  => 'Month',
                4  => 'Form',
                5  => 'Type',
                6  => 'MaterialCode',
                7  => 'MaterialName',
                8  => 'Unit',
                9  => 'StockQty',
                10 => 'StockValue',
            ],

        ];

        if (!isset($uniqueColumns[$table])) {
            throw new \Exception("Tidak ada kolom unik untuk tabel $table");
        }

        if (!isset($columnMappings[$table])) {
            throw new \Exception("Tidak ada mapping kolom untuk tabel $table");
        }

        $uniqueIdColumn = $uniqueColumns[$table];
        $mapping = $columnMappings[$table];

        $spreadsheet = IOFactory::load($filePath);
        $sheet = $sheetName ? $spreadsheet->getSheetByName($sheetName) : $spreadsheet->getActiveSheet();
        if (!$sheet) {
            throw new \Exception("Sheet tidak ditemukan");
        }

        $rows = $sheet->toArray(null, true, true, false);
        
        // 🔍 LOG TOTAL ROWS
        Log::info("📊 EXCEL LOADED", [
            'total_rows_including_header' => count($rows),
            'sheet_name' => $sheet->getTitle()
        ]);
        
        array_shift($rows); // Skip header

        // 🔍 LOG SETELAH SKIP HEADER
        Log::info("📊 AFTER SKIP HEADER", [
            'total_data_rows' => count($rows)
        ]);

        $columnsInfo = DB::select("
            SELECT column_name, data_type 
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

        $processedCount = 0;
        $skippedCount = 0;
        $errorCount = 0;
        $skippedRows = [];
        $errorRows = [];
        
        // 🔍 TRACKING UNTUK 3 ID YANG HILANG
        $searchIds = ['BUD20260105', 'BUD20260108', 'BUD20260131'];
        $foundIds = [];

        foreach ($rows as $rowNumber => $row) {
            $excelRowNumber = $rowNumber + 2;
            
            try {
                // 🔍 LOG RAW ID untuk setiap row
                $rawId = $row[0] ?? 'NULL';
                
                // CEK apakah ini salah satu dari 3 ID yang dicari
                if (in_array($rawId, $searchIds)) {
                    Log::warning("🔍 FOUND TARGET ID!", [
                        'excel_row' => $excelRowNumber,
                        'raw_id' => $rawId,
                        'full_row' => $row
                    ]);
                    $foundIds[] = $rawId;
                }
                
                // CEK ROW KOSONG TOTAL
                $isCompletelyEmpty = true;
                foreach ($row as $cell) {
                    if ($cell !== null && $cell !== '') {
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

                // MAPPING
                foreach ($mapping as $excelIndex => $dbColumn) {
                    $cellValue = $row[$excelIndex] ?? null;
                    $rowData[$dbColumn] = self::processCell($cellValue, $dbColumn, $dateColumns);
                }

                // AMBIL ID
                $uniqueIdValue = $row[0] ?? null;
                
                // Normalisasi
                if ($uniqueIdValue !== null && $uniqueIdValue !== '') {
                    $uniqueIdValue = trim((string) $uniqueIdValue);
                }
                
                // SKIP jika NULL atau empty
                if ($uniqueIdValue === null || $uniqueIdValue === '') {
                    $skippedCount++;
                    
                    Log::warning("⏭️ SKIPPED - ID is null/empty", [
                        'excel_row' => $excelRowNumber,
                        'raw_id' => $row[0] ?? 'NULL',
                        'after_trim' => $uniqueIdValue
                    ]);
                    
                    $skippedRows[] = [
                        'excel_row' => $excelRowNumber,
                        'id' => 'NULL_OR_EMPTY',
                        'reason' => 'ID is null or empty string'
                    ];
                    
                    continue;
                }

                // Update rowData
                $rowData[$uniqueIdColumn] = $uniqueIdValue;

                // Cek exists
                $exists = DB::table($table)
                    ->where($uniqueIdColumn, $uniqueIdValue)
                    ->exists();

                // Filter kolom
                $rowDataFiltered = array_intersect_key($rowData, array_flip($dbColumns));

                if ($exists) {
                    // UPDATE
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
                    // INSERT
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
                    'full_row' => $row
                ]);
                
                $errorRows[] = [
                    'excel_row' => $excelRowNumber,
                    'id' => $row[0] ?? 'UNKNOWN',
                    'error' => $e->getMessage()
                ];
            }
        }

        // 🔍 FINAL SUMMARY LOG
        Log::info("=" . str_repeat("=", 70));
        Log::info("📊 IMPORT SUMMARY FOR: $table");
        Log::info("=" . str_repeat("=", 70));
        Log::info("Total rows in Excel (after header): " . count($rows));
        Log::info("✅ Processed: $processedCount");
        Log::info("⏭️  Skipped: $skippedCount");
        Log::info("❌ Errors: $errorCount");
        Log::info("=" . str_repeat("=", 70));
        
        // 🔍 LOG 3 ID YANG DICARI
        Log::info("🔍 SEARCH RESULTS FOR TARGET IDS:");
        foreach ($searchIds as $searchId) {
            if (in_array($searchId, $foundIds)) {
                Log::info("✅ FOUND: $searchId");
            } else {
                Log::error("❌ NOT FOUND: $searchId - This ID does not exist in Excel or was skipped!");
            }
        }
        Log::info("=" . str_repeat("=", 70));

        return [
            'success' => true,
            'table' => $table,
            'processed' => $processedCount,
            'skipped' => $skippedCount,
            'errors' => $errorCount,
            'total_rows' => count($rows),
            'skipped_rows' => $skippedRows,
            'error_rows' => $errorRows
        ];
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
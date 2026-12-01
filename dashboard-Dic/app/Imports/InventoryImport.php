<?php

namespace App\Imports;

use App\Models\Inventory;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\{
    ToCollection,
    WithMultipleSheets,
    WithStartRow
};
use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class InventoryImport implements
    ToCollection,
    WithStartRow,
    WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            'Inventory' => $this
        ];
    }

    public function startRow(): int
    {
        return 2;
    }

    /**
     * ✅ OPTIMAL UPSERT untuk id_inventory UNIK
     * - Gunakan Laravel upsert() native (super cepat!)
     * - Jika id_inventory exists → UPDATE
     * - Jika id_inventory baru → INSERT
     * - Semua dalam 1 query bulk!
     */
    public function collection(Collection $rows)
    {
        $startTime = microtime(true);
        
        Log::info("🚀 INVENTORY IMPORT STARTED", [
            'total_rows' => $rows->count()
        ]);
        
        // 📦 PREPARE data untuk upsert
        $dataToUpsert = [];
        $skippedCount = 0;
        
        foreach ($rows as $index => $row) {
            $id = $row[0] ?? null;
            
            if (!$id) {
                $skippedCount++;
                continue;
            }
            
            $stockDate = $this->excelDate($row[1] ?? null);
            
            if (!$stockDate) {
                $skippedCount++;
                Log::warning("⚠️ SKIPPED - StockDate kosong", [
                    'row' => $index + 2,
                    'id_inventory' => $id
                ]);
                continue;
            }
            
            $dataToUpsert[] = [
                'id_inventory' => $id,
                'StockDate'    => $stockDate,
                'InDate'       => $this->excelDate($row[2] ?? null),
                'Form'         => $row[3] ?? null,
                'Type'         => $row[4] ?? null,
                'Criteria'     => $row[5] ?? null,
                'ProductCode'  => $row[6] ?? null,
                'ProductName'  => $row[7] ?? null,
                'FGCat'        => $row[8] ?? null,
                'BatchNo'      => $row[9] ?? null,
                'Unit'         => $row[10] ?? null,
                'Sloc'         => $row[11] ?? null,
                'Price'        => is_numeric($row[12] ?? null) ? $row[12] : null,
                'Quantity'     => is_numeric($row[13] ?? null) ? $row[13] : null,
                'Amount'       => is_numeric($row[14] ?? null) ? $row[14] : null,
                'Expired'      => $row[15] ?? null,
                'Scenario'     => $row[16] ?? null,
                'created_at'   => now(),
                'updated_at'   => now(),
            ];
        }
        
        if (empty($dataToUpsert)) {
            Log::warning("⚠️ NO DATA TO IMPORT");
            return;
        }
        
        // ✅ BULK UPSERT (super cepat!)
        // Laravel akan otomatis:
        // - INSERT jika id_inventory belum ada
        // - UPDATE jika id_inventory sudah ada
        
        try {
            // Process per chunk 500 rows untuk avoid memory/query size limit
            $totalUpserted = 0;
            
            foreach (array_chunk($dataToUpsert, 500) as $chunkIndex => $chunk) {
                DB::table('tb_inventory')->upsert(
                    $chunk,
                    ['id_inventory'],  // ← Unique key
                    [
                        'StockDate', 'InDate', 'Form', 'Type', 'Criteria',
                        'ProductCode', 'ProductName', 'FGCat', 'BatchNo',
                        'Unit', 'Sloc', 'Price', 'Quantity', 'Amount',
                        'Expired', 'updated_at'
                    ]  // ← Columns to update if exists
                );
                
                $totalUpserted += count($chunk);
                
                Log::info("📦 Chunk processed", [
                    'chunk' => $chunkIndex + 1,
                    'rows' => count($chunk),
                    'total_processed' => $totalUpserted
                ]);
            }
            
            $duration = round(microtime(true) - $startTime, 2);
            
            Log::info("=" . str_repeat("=", 70));
            Log::info("✅ INVENTORY IMPORT COMPLETED");
            Log::info("=" . str_repeat("=", 70));
            Log::info("📊 Total processed: " . $totalUpserted);
            Log::info("⏭️  Skipped: " . $skippedCount);
            Log::info("⏱️  Duration: {$duration}s");
            Log::info("=" . str_repeat("=", 70));
            
        } catch (\Exception $e) {
            Log::error("❌ INVENTORY IMPORT FAILED", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            throw $e;
        }
    }

     private function excelDate($value)
{
    if ($value !== null) {
        $value = trim((string) $value);
    }

    if (
        $value === null ||
        $value === '' ||
        $value === '0' ||
        strtoupper($value) === 'EXPIRED'
    ) {
        return null;
    }

    if (is_numeric($value)) {
        return Carbon::instance(
            Date::excelToDateTimeObject($value)
        )->format('d-m-Y');
    }

    try {
        return Carbon::parse($value)->format('d-m-Y');
    } catch (\Exception $e) {
        return null;
    }
}
}
<?php

namespace App\Imports;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\{
    ToCollection,
    WithMultipleSheets,
    WithStartRow
};
use PhpOffice\PhpSpreadsheet\Shared\Date;

class MonthlystockImport implements
    ToCollection,
    WithStartRow,
    WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            'MonthlyStock' => $this // nama sheet Excel
        ];
    }

    public function startRow(): int
    {
        return 2; // skip header
    }

    /**
     * ✅ BULK UPSERT Monthly Stock
     * - Unique key: id_monthlystock
     * - Insert / Update otomatis
     */
    public function collection(Collection $rows)
    {
        $startTime = microtime(true);

        Log::info("🚀 MONTHLY STOCK IMPORT STARTED", [
            'total_rows' => $rows->count()
        ]);

        $dataToUpsert = [];
        $skippedCount = 0;

        foreach ($rows as $index => $row) {

            $id = $row[0] ?? null;

            if (!$id) {
                $skippedCount++;
                continue;
            }

            $date = $this->excelDate($row[1] ?? null);

            if (!$date) {
                $skippedCount++;
                Log::warning("⚠️ SKIPPED - Date kosong / invalid", [
                    'row' => $index + 2,
                    'id_monthlystock' => $id
                ]);
                continue;
            }

            $year  = $row[2] ?? null;
            $month = $row[3] ?? null;

            $dataToUpsert[] = [
                'id_monthlystock' => $id,
                'Date'            => $date,
                'Year'            => is_numeric($year) ? (int) $year : null,
                'Month'           => is_numeric($month) ? (int) $month : null,
                'Form'            => $row[4] ?? null,
                'Type'            => $row[5] ?? null,
                'MaterialCode'    => $row[6] ?? null,
                'MaterialName'    => $row[7] ?? null,
                'Unit'            => $row[8] ?? null,
                'StockQty'        => is_numeric($row[9] ?? null) ? $row[9] : null,
                'StockValue'      => is_numeric($row[10] ?? null) ? $row[10] : null,
                'created_at'      => now(),
                'updated_at'      => now(),
            ];
        }

        if (empty($dataToUpsert)) {
            Log::warning("⚠️ NO DATA TO IMPORT");
            return;
        }

        try {
            $totalUpserted = 0;

            foreach (array_chunk($dataToUpsert, 500) as $chunkIndex => $chunk) {

                DB::table('tb_monthlystock')->upsert(
                    $chunk,
                    ['id_monthlystock'], // unique key
                    [
                        'Date', 'Year', 'Month', 'Form', 'Type',
                        'MaterialCode', 'MaterialName', 'Unit',
                        'StockQty', 'StockValue', 'updated_at'
                    ]
                );

                $totalUpserted += count($chunk);

                Log::info("📦 Chunk processed", [
                    'chunk' => $chunkIndex + 1,
                    'rows' => count($chunk),
                    'total_processed' => $totalUpserted
                ]);
            }

            $duration = round(microtime(true) - $startTime, 2);

            Log::info(str_repeat("=", 70));
            Log::info("✅ MONTHLY STOCK IMPORT COMPLETED");
            Log::info("📊 Total processed: {$totalUpserted}");
            Log::info("⏭️  Skipped: {$skippedCount}");
            Log::info("⏱️  Duration: {$duration}s");
            Log::info(str_repeat("=", 70));

        } catch (\Exception $e) {
            Log::error("❌ MONTHLY STOCK IMPORT FAILED", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            throw $e;
        }
    }

    /**
     * 📅 Handle Excel Date & String Date
     */
    private function excelDate($value)
    {
        if ($value !== null) {
            $value = trim((string) $value);
        }

        if (
            $value === null ||
            $value === '' ||
            $value === '0'
        ) {
            return null;
        }

        if (is_numeric($value)) {
            return Carbon::instance(
                Date::excelToDateTimeObject($value)
            )->format('Y-m-d');
        }

        try {
            return Carbon::parse($value)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }
}

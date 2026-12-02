<?php

namespace App\Imports;

use App\Models\ExpenseBudget;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithStartRow;

class ExpenseBudgetImport implements ToModel, WithChunkReading, WithBatchInserts, WithStartRow
{
    public function startRow(): int
    {
        return 2;
    }

    private function parseNum($val): float
    {
        if ($val === null || trim((string) $val) === '') {
            return 0.0;
        }
        if (is_int($val) || is_float($val)) {
            return (float) $val;
        }
        $clean = preg_replace('/[^\d,.\-]/', '', trim((string) $val));
        if (str_contains($clean, ',') && str_contains($clean, '.')) {
            $clean = strrpos($clean, ',') > strrpos($clean, '.')
                ? str_replace(',', '.', str_replace('.', '', $clean))
                : str_replace(',', '', $clean);
        } elseif (str_contains($clean, ',')) {
            $clean = preg_match('/,\d{1,2}$/', $clean)
                ? str_replace(',', '.', $clean)
                : str_replace(',', '', $clean);
        }
        return is_numeric($clean) ? (float) $clean : 0.0;
    }

    public function model(array $row)
    {
        $year = isset($row[0]) && is_numeric($row[0]) ? (int) $row[0] : 0;
        $month = isset($row[1]) && is_numeric($row[1]) ? (int) $row[1] : 0;
        if ($year <= 0 || $month < 1 || $month > 12) {
            return null;
        }

        $sourceRaw = strtolower(trim((string) ($row[2] ?? 'budget')));
        $source = in_array($sourceRaw, ['budget', 'forecast'], true) ? $sourceRaw : 'budget';

        return new ExpenseBudget([
            'year'         => $year,
            'month'        => $month,
            'source'       => $source,
            'expense_type' => isset($row[3]) ? trim((string) $row[3]) : null,
            'account_code' => trim((string) ($row[4] ?? '')),
            'account_name' => isset($row[5]) ? trim((string) $row[5]) : null,
            'class'        => isset($row[6]) ? trim((string) $row[6]) : null,
            'amount_idr'   => $this->parseNum($row[7] ?? 0),
        ]);
    }

    public function chunkSize(): int
    {
        return 500;
    }

    public function batchSize(): int
    {
        return 500;
    }
}
<?php

namespace App\Imports;

use App\Models\Expanse;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithStartRow;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class ExpanseImport implements ToModel, WithChunkReading, WithBatchInserts, WithStartRow
{
    public function startRow(): int
    {
        return 2;
    }

    private function parseIntVal($val): int
    {
        if ($val === null || trim((string) $val) === '') {
            return 0;
        }
        if (is_numeric($val)) {
            return (int) round((float) $val);
        }
        $clean = preg_replace('/[^\d\-]/', '', trim((string) $val));
        return is_numeric($clean) ? (int) $clean : 0;
    }

    private function parseDate($val, int $fallbackYear = 0, int $fallbackMonth = 0): ?string
    {
        if ($val !== null && trim((string) $val) !== '') {
            if (is_numeric($val)) {
                try {
                    return ExcelDate::excelToDateTimeObject((float) $val)->format('Y-m-d');
                } catch (\Throwable $e) {
                    // lanjut fallback year/month
                }
            }
            try {
                return Carbon::parse((string) $val)->format('Y-m-d');
            } catch (\Throwable $e) {
                // lanjut fallback year/month
            }
        }

        if ($fallbackYear >= 2000 && $fallbackMonth >= 1 && $fallbackMonth <= 12) {
            return sprintf('%04d-%02d-01', $fallbackYear, $fallbackMonth);
        }

        return null;
    }

    private function parseNum($val): float
    {
        if ($val === null || trim((string) $val) === '') {
            return 0.0;
        }
        if (is_int($val) || is_float($val)) {
            return (float) $val;
        }

        $clean = preg_replace('/[^\d,.\-eE+]/', '', trim((string) $val));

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

    /**
     * Format Excel baru (9 kolom):
     * [0] ID | [1] Year | [2] Month | [3] Class | [4] CostType | [5] CostCode | [6] CostName | [7] Budget | [8] Expense
     */
    public function model(array $row)
    {
        $extId = isset($row[0]) ? trim((string) $row[0]) : '';
        $year = $this->parseIntVal($row[1] ?? 0);
        $month = $this->parseIntVal($row[2] ?? 0);
        $class = isset($row[3]) ? trim((string) $row[3]) : null;
        $costType = isset($row[4]) ? trim((string) $row[4]) : null;
        $costCode = isset($row[5]) ? trim((string) $row[5]) : null;
        $costName = isset($row[6]) ? trim((string) $row[6]) : null;
        $budget = $this->parseNum($row[7] ?? 0);
        $expense = $this->parseNum($row[8] ?? 0);

        $date = $this->parseDate(null, $year, $month);

        if (
            $extId === ''
            && !$date
            && empty($class)
            && empty($costType)
            && empty($costCode)
            && empty($costName)
            && $budget == 0.0
            && $expense == 0.0
        ) {
            return null;
        }

        return new Expanse([
            'external_id'    => $extId !== '' ? $extId : null,
            'year'           => $year > 0 ? $year : ($date ? (int) substr($date, 0, 4) : null),
            'month'          => ($month >= 1 && $month <= 12) ? $month : ($date ? (int) substr($date, 5, 2) : null),
            'date'           => $date,
            'class'          => $class !== '' ? $class : null,
            'cost_type'      => $costType !== '' ? $costType : null,
            'cost_code'      => $costCode !== '' ? $costCode : null,
            'cost_name'      => $costName !== '' ? $costName : null,
            'cost_elmt'      => $costCode !== '' ? $costCode : null,
            'cost_elmt_name' => $costName !== '' ? $costName : null,
            'budget'         => $budget,
            'expense'        => $expense,
            'value'          => $expense,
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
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

    private function parseDate($val): ?string
    {
        if ($val === null || trim((string) $val) === '') {
            return null;
        }
        if (is_numeric($val)) {
            try {
                return ExcelDate::excelToDateTimeObject((float) $val)->format('Y-m-d');
            } catch (\Throwable $e) {
                return null;
            }
        }
        try {
            return Carbon::parse((string) $val)->format('Y-m-d');
        } catch (\Throwable $e) {
            return null;
        }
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
        $date = $this->parseDate($row[0] ?? null);
        if (!$date) {
            return null;
        }

        return new Expanse([
            'date'             => $date,
            'cost_center'      => isset($row[1]) ? trim((string) $row[1]) : null,
            'cost_center_name' => isset($row[2]) ? trim((string) $row[2]) : null,
            'cost_elmt'        => isset($row[3]) ? trim((string) $row[3]) : null,
            'cost_elmt_name'   => isset($row[4]) ? trim((string) $row[4]) : null,
            'pay_to'           => isset($row[5]) ? trim((string) $row[5]) : null,
            'code_acc'         => isset($row[6]) ? trim((string) $row[6]) : null,
            'code_own'         => isset($row[7]) ? trim((string) $row[7]) : null,
            'code_form'        => isset($row[8]) ? trim((string) $row[8]) : null,
            'value'            => $this->parseNum($row[9] ?? 0),
            'department'       => isset($row[10]) ? trim((string) $row[10]) : null,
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
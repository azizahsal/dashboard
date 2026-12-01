<?php

namespace App\Imports;

use App\Models\Daily;
use Maatwebsite\Excel\Concerns\{
    ToModel,
    WithChunkReading,
    WithBatchInserts,
    WithStartRow,
    WithMultipleSheets
};
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Carbon\Carbon;

class DailyImport implements
    ToModel,
    WithChunkReading,
    WithBatchInserts,
    WithStartRow,
    WithMultipleSheets
{

    public function sheets(): array
    {
        return [
            'Daily' => $this
        ];
    }

    public function startRow(): int
    {
        return 2;
    }

    public function model(array $row)
    {
        return new Daily([
            'id_daily'         => $row[0] ?? null,   
            'Dates'       => $this->excelDate($row[1] ?? null),
            'Production'   => is_numeric($row[2] ?? null) ? $row[2] : null,
            'Sales'      => is_numeric($row[3] ?? null) ? $row[3] : null,
            'Form'       => $row[4] ?? null,
            'Type'       => $row[5] ?? null,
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
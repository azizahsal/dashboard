<?php

namespace App\Imports;

use App\Models\Remain;
use Maatwebsite\Excel\Concerns\{
    ToModel,
    WithStartRow,
    WithChunkReading,
    WithBatchInserts,
    WithEvents
};
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Carbon\Carbon;

class RemainImport implements ToModel, WithChunkReading, WithBatchInserts, WithStartRow, WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            'Remain' => $this
        ];
    }

    public function startRow(): int
    {
        return 2;
    }

    public function model(array $row)
    {
        return new Remain([
            'id_remain'         => $row[0] ?? null,
            'PODate' => $this->excelDate($row[1] ?? null),
            'DateDlv' => $this->excelDate($row[2] ?? null),
            'Year'  => is_numeric($row[3] ?? null) ? (int)$row[3] : null,
            'Month'           => $row[4] ?? null,
            'Class'           => $row[5] ?? null,
            'Category'           => $row[6] ?? null,
            'PONumber'           => $row[7] ?? null,
            'CustomerCode'           => $row[8] ?? null,
            'CustomerName'           => $row[9] ?? null,
            'ProductCode'           => $row[10] ?? null,
            'ProductName'           => $row[11] ?? null,
            'OrderQty'       => is_numeric($row[12] ?? null) ? $row[12] : null,
            'RemainQty'    => is_numeric($row[13] ?? null) ? $row[13] : null,
            'RemainAmount'        => is_numeric($row[14] ?? null) ? $row[14] : null,
            'RemainGM'     => is_numeric($row[15] ?? null) ? $row[15] : null,
            'TotalRemain'        => is_numeric($row[16] ?? null) ? $row[16] : null,
            'StockQty'        => is_numeric($row[17] ?? null) ? $row[17] : null,
            'ShortQty'        => is_numeric($row[18] ?? null) ? $row[18] : null,
        ]);
    }

    public function chunkSize(): int { return 500; }
    public function batchSize(): int { return 500; }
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



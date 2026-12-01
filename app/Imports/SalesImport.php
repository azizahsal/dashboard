<?php

namespace App\Imports;

use App\Models\Sales;
use Maatwebsite\Excel\Concerns\{
    ToModel,
    WithChunkReading,
    WithBatchInserts,
    WithStartRow,
    WithMultipleSheets
};
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Carbon\Carbon;

class SalesImport implements
    ToModel,
    WithChunkReading,
    WithBatchInserts,
    WithStartRow,
    WithMultipleSheets
{

    public function sheets(): array
    {
        return [
            'Sales' => $this
        ];
    }

    public function startRow(): int
    {
        return 2; // skip header
    }

    public function model(array $row)
    {
        return new Sales([
            'id_sales'             => $row[0] ?? null,
            'Year'            => is_numeric($row[1] ?? null) ? $row[1] : null,
            'Month'               => $row[2] ?? null,
            'Class'               => $row[3] ?? null,
            'Category'           => $row[4] ?? null,
            'Sls_Qty'              => is_numeric($row[5] ?? null) ? $row[5] : null,
            'Sls_Amnt'        => is_numeric($row[6] ?? null) ? $row[6] : null,
            'Sls_GM'         => is_numeric($row[7] ?? null) ? $row[7] : null,
            'Sls_GM_percent'   => is_numeric($row[8] ?? null) ? $row[8] : null,
            'CustomerCode'           => $row[9] ?? null,
            'CustomerName'           => $row[10] ?? null,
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

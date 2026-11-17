<?php

namespace App\Imports;

use App\Models\Budget;
use Maatwebsite\Excel\Concerns\{
    ToModel,
    WithChunkReading,
    WithBatchInserts,
    WithStartRow,
    WithMultipleSheets
};
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Carbon\Carbon;

class BudgetImport implements
    ToModel,
    WithChunkReading,
    WithBatchInserts,
    WithStartRow,
    WithMultipleSheets
{

    public function sheets(): array
    {
        return [
            'Budget' => $this
        ];
    }

    public function startRow(): int
    {
        return 2;
    }

    public function model(array $row)
    {
        return new Budget([
            'id_budget'          => $row[0] ?? null, 
            'Year'             => is_numeric($row[1] ?? null) ? $row[1] : null,
            'Month'      => $row[2] ?? null,
            'Class'  =>  $row[3] ?? null,
            'Category'        => $row[4] ?? null,
            'Bud_qty'   => is_numeric($row[5] ?? null) ? $row[5] : null,
            'Bud_amnt'           => is_numeric($row[6] ?? null) ? $row[6] : null,
            'Bud_gm'         =>is_numeric($row[7] ?? null) ? $row[7] : null,
            'Bud_gm_precent'         => is_numeric($row[8] ?? null) ? $row[8] : null,
            'CustomerCode'           => $row[9] ?? null,
            'CustomerName'           => $row[10] ?? null,
            'Sales'                  => $row[11] ?? null,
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

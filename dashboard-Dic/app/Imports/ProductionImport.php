<?php

namespace App\Imports;

use App\Models\Production;
use Maatwebsite\Excel\Concerns\{
    ToModel,
    WithChunkReading,
    WithBatchInserts,
    WithStartRow,
    WithMultipleSheets
};
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Carbon\Carbon;

class ProductionImport implements
    ToModel,
    WithChunkReading,
    WithBatchInserts,
    WithStartRow,
    WithMultipleSheets
{
    protected $sheetName = 'Production'; // sheet yang kita mau import

    public function startRow(): int
    {
        return 2; // skip header
    }

    public function sheets(): array
    {
        return [
            $this->sheetName => $this, // hanya sheet Production yang di-import
        ];
    }

    public function model(array $row)
    {
        if (empty($row[0]) || strtoupper(trim($row[0])) === 'CATEGORY') {
            return null; 
        }

        return new Production([
            'id_production'        => $row[0] ?? null,
            'ScheduleDate' => $this->excelDate($row[1] ?? null),
            'Factory'      => $row[2] ?? null,
            'MachineName'       =>  $row[3] ?? null,
            'Form'    => $row[4] ?? null,
            'Type'  => $row[5] ?? null,
            'ProductCode'      =>$row[6] ?? null,
            'ProductName'         => $row[7] ?? null,
            'Batch'          => $row[8] ?? null,
            'TargetQty'          => is_numeric($row[9] ?? null) ? $row[9] : null,
            'ResultQty'     => is_numeric($row[10] ?? null) ? $row[10] : null,
            'FGCat'         =>  $row[11] ?? null,
            'Yield_precent' => is_numeric($row[12] ?? null) ? $row[12] : null,
            'Flag'          => $row[13] ?? null,
        ]);
    }

    public function chunkSize(): int
    {
        return 1000;
    }

    public function batchSize(): int
    {
        return 1000;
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

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Helpers\ExcelImportHelper;

class ImportController extends Controller
{
    /**
     * Tampilkan halaman import
     */
    public function index()
    {
        return view('import.index');
    }

    /**
     * Import Excel - Multi Table
     */
    public function import(Request $request)
    {
        ini_set('max_execution_time', 0);
        ini_set('memory_limit', '20480M');

        $request->validate([
            'file' => 'required|mimes:xlsx,xls',
            'table' => 'required|string'
        ]);

        $file = $request->file('file');
        $path = $file->getRealPath();
        $table = $request->input('table');

        try {
            // Mapping tabel yang valid
            $validTables = [
                'tb_budget',
                'tb_sales',
                'tb_remain',
                'tb_production',
                'tb_inventory',
                'tb_daily',
                'tb_monthlystock',
            ];

            // Validasi table
            if (!in_array($table, $validTables)) {
                return back()->with('error', 'Tabel tidak valid!');
            }

            // Import dengan sheet name (optional)
            $sheetName = $this->getSheetName($table);
            
            // ✅ Terima hasil dari helper
            $result = ExcelImportHelper::importExcelUnique($path, $table, $sheetName);

            // ✅ Kirim ke session untuk ditampilkan di console browser
            return back()
                ->with('success', "Data berhasil diimport ke {$table}!")
                ->with('import_result', $result);

        } catch (\Exception $e) {
            return back()->with('error', 'Import gagal: ' . $e->getMessage());
        }
    }

    /**
     * Import All Sheets at Once
     */
    public function importAll(Request $request)
    {
        ini_set('max_execution_time', 0);
        ini_set('memory_limit', '20480M');

        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        $file = $request->file('file');
        $path = $file->getRealPath();

        try {
            // Mapping sheet name => table name
            $sheets = [
                'Budget'      => 'tb_budget',
                'Sales'       => 'tb_sales',
                'Remain'      => 'tb_remain',
                'Production'  => 'tb_production',
                'Inventory'   => 'tb_inventory',
                'Daily'       => 'tb_daily',
                'MonthlyStock' => 'tb_monthlystock',
            ];

            $allResults = [];
            $successCount = 0;
            $errors = [];

            foreach ($sheets as $sheetName => $table) {
                try {
                    $result = ExcelImportHelper::importExcelUnique($path, $table, $sheetName);
                    $allResults[] = $result;
                    $successCount++;
                } catch (\Exception $e) {
                    $errors[] = "Sheet '{$sheetName}': " . $e->getMessage();
                }
            }

            if ($successCount > 0 && empty($errors)) {
                return back()
                    ->with('success', "Semua sheet berhasil diimport ({$successCount} tabel)!")
                    ->with('import_result', [
                        'success' => true,
                        'all_results' => $allResults
                    ]);
            } elseif ($successCount > 0 && !empty($errors)) {
                return back()
                    ->with('warning', "Sebagian berhasil diimport ({$successCount} tabel). Error: " . implode(', ', $errors))
                    ->with('import_result', [
                        'success' => true,
                        'all_results' => $allResults,
                        'errors' => $errors
                    ]);
            } else {
                return back()->with('error', 'Semua import gagal: ' . implode(', ', $errors));
            }

        } catch (\Exception $e) {
            return back()->with('error', 'Import gagal: ' . $e->getMessage());
        }
    }

    /**
     * Get default sheet name based on table
     */
    private function getSheetName($table)
    {
        $mapping = [
            'tb_budget'     => 'Budget',
            'tb_sales'      => 'Sales',
            'tb_remain'     => 'Remain',
            'tb_production' => 'Production',
            'tb_inventory'  => 'Inventory',
            'tb_daily'      => 'Daily',
            'tb_monthlystock' => 'MonthlyStock',
        ];

        return $mapping[$table] ?? null;
    }

    /**
     * AJAX - Get import progress (optional for future use)
     */
    public function getProgress(Request $request)
    {
        // Untuk progress bar real-time (jika diperlukan)
        $progress = session('import_progress', 0);
        return response()->json(['progress' => $progress]);
    }
}
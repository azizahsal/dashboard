<?php

namespace App\Http\Controllers;

use App\Helpers\ExcelImportHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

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
            'table' => 'required|string',
        ]);

        $file = $request->file('file');
        $path = $file->getRealPath();
        $table = $request->input('table');

        try {
            $validTables = [
                'tb_budget',
                'tb_sales',
                'tb_remain',
                'tb_production',
                'tb_inventory',
                'tb_daily',
                'tb_monthlystock',
                'tb_expanse',
                'tb_expense_budget',
            ];

            if (!in_array($table, $validTables, true)) {
                return back()->with('error', 'Tabel tidak valid!');
            }

            $sheetName = $this->getSheetName($table);

            $result = ExcelImportHelper::importExcelUnique($path, $table, $sheetName);

            if (in_array($table, ['tb_expanse', 'tb_expense_budget'], true)) {
                Cache::forget('expense:available_years');
            }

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
            'file' => 'required|mimes:xlsx,xls',
        ]);

        $file = $request->file('file');
        $path = $file->getRealPath();

        try {
            $sheets = [
                'Budget'        => 'tb_budget',
                'Sales'         => 'tb_sales',
                'Remain'        => 'tb_remain',
                'Production'    => 'tb_production',
                'Inventory'     => 'tb_inventory',
                'Daily'         => 'tb_daily',
                'MonthlyStock'  => 'tb_monthlystock',
                'Expanse'       => 'tb_expanse',
                'ExpenseBudget' => 'tb_expense_budget',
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

            Cache::forget('expense:available_years');

            if ($successCount > 0 && empty($errors)) {
                return back()
                    ->with('success', "Semua sheet berhasil diimport ({$successCount} tabel)!")
                    ->with('import_result', [
                        'success' => true,
                        'all_results' => $allResults,
                    ]);
            } elseif ($successCount > 0 && !empty($errors)) {
                return back()
                    ->with('warning', "Sebagian berhasil diimport ({$successCount} tabel). Error: " . implode(', ', $errors))
                    ->with('import_result', [
                        'success' => true,
                        'all_results' => $allResults,
                        'errors' => $errors,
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
            'tb_budget'        => 'Budget',
            'tb_sales'         => 'Sales',
            'tb_remain'        => 'Remain',
            'tb_production'    => 'Production',
            'tb_inventory'     => 'Inventory',
            'tb_daily'         => 'Daily',
            'tb_monthlystock'  => 'MonthlyStock',
            'tb_expanse'       => 'Expanse',
            'tb_expense_budget' => 'ExpenseBudget',
        ];

        return $mapping[$table] ?? null;
    }

    /**
     * AJAX - Get import progress (optional for future use)
     */
    public function getProgress(Request $request)
    {
        $progress = session('import_progress', 0);
        return response()->json(['progress' => $progress]);
    }
}
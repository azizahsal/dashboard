<?php

namespace App\Http\Controllers;

use App\Services\ExcelToMysqlSyncService;
use Illuminate\Http\Request;

class AccessSyncController extends Controller
{
    protected $syncService;

    public function __construct(ExcelToMysqlSyncService $syncService)
    {
        $this->syncService = $syncService;
    }

    /**
     * Cek apakah folder & file Excel sumber sync bisa diakses.
     */
    public function testConnection()
    {
        try {
            $dir = rtrim(env('EXCEL_SYNC_PATH', 'D:\\Data'), '\\/');
            $output = "📂 Folder sumber Excel: {$dir}\n\n";

            if (!is_dir($dir)) {
                return response("<pre>❌ Folder tidak ditemukan: {$dir}</pre>", 404);
            }
            $output .= "✅ Folder ditemukan\n\n";

            $files = ['Budget', 'Sales', 'Production', 'Inventory', 'Daily', 'Remain', 'MonthlyStock', 'RMlevel'];
            foreach ($files as $name) {
                $path = $dir . DIRECTORY_SEPARATOR . $name . '.xlsx';
                if (file_exists($path)) {
                    $output .= "✅ {$name}.xlsx — " . number_format(filesize($path) / 1024, 0) . " KB, diubah " . date('Y-m-d H:i:s', filemtime($path)) . "\n";
                } else {
                    $output .= "❌ {$name}.xlsx — tidak ditemukan\n";
                }
            }

            return response("<pre>{$output}</pre>");

        } catch (\Exception $e) {
            return response("<pre>❌ Error: " . $e->getMessage() . "</pre>", 500);
        }
    }

    /**
     * Sync semua tabel
     */
    public function syncAll()
    {
        try {
            // A manual click means "sync right now" regardless of whether the file's mtime changed.
            $results = $this->syncService->syncAll(force: true);

            // Format output untuk web
            $html = "<h1>✅ Sync Completed</h1>";
            $html .= "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
            $html .= "<tr style='background: #f0f0f0;'><th>Table</th><th>Status</th><th>Processed</th><th>Duration</th></tr>";

            foreach ($results as $table => $result) {
                $status = $result['success'] ? '✅' : '❌';
                $processed = $result['processed'] ?? 0;
                $duration = ($result['duration'] ?? 0) . 's';

                $html .= "<tr>";
                $html .= "<td>{$table}</td>";
                $html .= "<td>{$status}</td>";
                $html .= "<td>{$processed}</td>";
                $html .= "<td>{$duration}</td>";
                $html .= "</tr>";
            }

            $html .= "</table>";

            return response($html);

        } catch (\Exception $e) {
            return response("<h1>❌ Sync Failed</h1><pre>" . $e->getMessage() . "</pre>", 500);
        }
    }

    /**
     * Sync single table
     */
    public function syncTable(Request $request)
    {
        $table = $request->input('table');

        try {
            $result = $this->syncService->syncTable($table, force: true);

            return response()->json([
                'success' => true,
                'result' => $result
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}

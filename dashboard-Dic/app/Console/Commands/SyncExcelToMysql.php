<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\ExcelToMysqlSyncService;

class SyncExcelToMysql extends Command
{
    protected $signature = 'sync:excel {--force : Re-sync every table even if its Excel file has not changed}';
    protected $description = 'Sync data from the Excel exports (EXCEL_SYNC_PATH) into MySQL';

    public function handle()
    {
        $this->info('🚀 Starting Excel to MySQL sync...');

        try {
            $service = app(ExcelToMysqlSyncService::class);
            $results = $service->syncAll($this->option('force'));

            $this->info('✅ Sync completed!');
            $this->table(
                ['Table', 'Status', 'Processed', 'Duration'],
                collect($results)->map(function($result, $table) {
                    return [
                        $table,
                        $result['success'] ? (($result['skipped'] ?? false) ? '⏭️  skipped' : '✅') : '❌',
                        $result['processed'] ?? 0,
                        ($result['duration'] ?? 0) . 's'
                    ];
                })
            );

        } catch (\Exception $e) {
            $this->error('❌ Sync failed: ' . $e->getMessage());
            return 1;
        }

        return 0;
    }
}

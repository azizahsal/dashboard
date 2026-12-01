<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * tb_sales / tb_budget / tb_production / tb_daily / tb_inventory / tb_monthlystock / tb_remain / tb_rmlevel
     * are created outside Laravel's migration system (synced from an Access DB), so we add indexes here via
     * raw ALTER TABLE instead of Schema::table(). Every one of these tables previously had only a PRIMARY KEY,
     * forcing a full table scan on every filtered dashboard/report query.
     */
    private array $indexes = [
        'tb_sales' => [
            'idx_sales_year_month' => ['Year', 'Month'],
            'idx_sales_class' => ['Class'],
            'idx_sales_category' => ['Category'],
        ],
        'tb_budget' => [
            'idx_budget_year_month' => ['Year', 'Month'],
            'idx_budget_class' => ['Class'],
            'idx_budget_category' => ['Category'],
        ],
        'tb_remain' => [
            'idx_remain_year_month' => ['Year', 'Month'],
            'idx_remain_class' => ['Class'],
            'idx_remain_category' => ['Category'],
            'idx_remain_podate' => ['PODate'],
        ],
        'tb_production' => [
            'idx_production_scheduledate' => ['ScheduleDate'],
            'idx_production_factory' => ['Factory'],
            'idx_production_machinename' => ['MachineName'],
            'idx_production_form' => ['Form'],
            'idx_production_type' => ['Type'],
        ],
        'tb_daily' => [
            'idx_daily_dates' => ['Dates'],
            'idx_daily_form' => ['Form'],
            'idx_daily_type' => ['Type'],
        ],
        'tb_inventory' => [
            'idx_inventory_form' => ['Form'],
            'idx_inventory_type' => ['Type'],
            'idx_inventory_sloc' => ['Sloc'],
            'idx_inventory_productcode' => ['ProductCode'],
        ],
        'tb_monthlystock' => [
            'idx_monthlystock_year_month' => ['Year', 'Month'],
            'idx_monthlystock_form' => ['Form'],
            'idx_monthlystock_type' => ['Type'],
            'idx_monthlystock_sloc' => ['SLoc'],
        ],
        'tb_rmlevel' => [
            'idx_rmlevel_type' => ['Type'],
            'idx_rmlevel_materialname' => ['MaterialName'],
            'idx_rmlevel_date' => ['Date'],
        ],
    ];

    public function up(): void
    {
        foreach ($this->indexes as $table => $defs) {
            if (!Schema::hasTable($table)) {
                continue;
            }
            $existing = $this->existingIndexNames($table);
            foreach ($defs as $indexName => $columns) {
                if (in_array($indexName, $existing, true)) {
                    continue;
                }
                $cols = implode('`, `', $columns);
                DB::statement("ALTER TABLE `{$table}` ADD INDEX `{$indexName}` (`{$cols}`)");
            }
        }
    }

    public function down(): void
    {
        foreach ($this->indexes as $table => $defs) {
            if (!Schema::hasTable($table)) {
                continue;
            }
            $existing = $this->existingIndexNames($table);
            foreach (array_keys($defs) as $indexName) {
                if (in_array($indexName, $existing, true)) {
                    DB::statement("ALTER TABLE `{$table}` DROP INDEX `{$indexName}`");
                }
            }
        }
    }

    private function existingIndexNames(string $table): array
    {
        $rows = DB::select("SHOW INDEX FROM `{$table}`");
        return array_values(array_unique(array_map(fn($r) => $r->Key_name, $rows)));
    }
};

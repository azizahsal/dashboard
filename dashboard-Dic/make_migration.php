<?php

$timestamp = date('Y_m_d_His');
$filename = "database/migrations/{$timestamp}_create_tb_rmlevel_table.php";

$content = '<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(\'tb_rmlevel\', function (Blueprint $table) {
            $table->string(\'id_rmlevel\')->primary();
            $table->date(\'Date\')->nullable();
            $table->string(\'Form\', 100)->nullable();
            $table->string(\'Type\', 100)->nullable();
            $table->string(\'ProductCode\', 100)->nullable();
            $table->string(\'MaterialName\', 255)->nullable();
            $table->string(\'Unit\', 50)->nullable();
            $table->decimal(\'Stock\', 15, 4)->nullable();
            $table->decimal(\'MinUse\', 15, 4)->nullable();
            $table->decimal(\'MaxUse\', 15, 4)->nullable();
            $table->decimal(\'AvgUse\', 15, 4)->nullable();
            $table->decimal(\'Reserved\', 15, 4)->nullable();
            $table->decimal(\'OS\', 15, 4)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(\'tb_rmlevel\');
    }
};
';

file_put_contents($filename, $content);
echo "Migration created: {$filename}\n";

<?php
$f = file_get_contents('app/Http/Controllers/DailyController.php');

$old = '    public function getRmLevelFilters()
    {
        $types = DB::table(\'tb_rmlevel\')
            ->select(\'Type\')
            ->distinct()
            ->orderBy(\'Type\')
            ->pluck(\'Type\')
            ->filter()
            ->values();

        $names = DB::table(\'tb_rmlevel\')
            ->select(\'MaterialName\')
            ->distinct()
            ->orderBy(\'MaterialName\')
            ->pluck(\'MaterialName\')
            ->filter()
            ->values();

        return response()->json([
            \'types\' => $types,
            \'names\' => $names,
        ]);
    }';

$new = '    public function getRmLevelFilters()
    {
        $types = DB::table(\'tb_rmlevel\')
            ->select(\'Type\')
            ->distinct()
            ->orderBy(\'Type\')
            ->pluck(\'Type\')
            ->filter()
            ->values();

        $names = DB::table(\'tb_rmlevel\')
            ->select(\'MaterialName\')
            ->distinct()
            ->orderBy(\'MaterialName\')
            ->pluck(\'MaterialName\')
            ->filter()
            ->values();

        // Mapping type -> list of material names
        $typeNames = [];
        $rows = DB::table(\'tb_rmlevel\')
            ->select(\'Type\', \'MaterialName\')
            ->distinct()
            ->orderBy(\'MaterialName\')
            ->get();
        foreach ($rows as $row) {
            if ($row->Type && $row->MaterialName) {
                $typeNames[$row->Type][] = $row->MaterialName;
            }
        }

        return response()->json([
            \'types\'      => $types,
            \'names\'      => $names,
            \'type_names\' => $typeNames,
        ]);
    }';

$replaced = str_replace($old, $new, $f);
if ($replaced === $f) {
    echo "WARNING controller: tidak ditemukan!\n";
} else {
    file_put_contents('app/Http/Controllers/DailyController.php', $replaced);
    echo "OK: controller updated\n";
}

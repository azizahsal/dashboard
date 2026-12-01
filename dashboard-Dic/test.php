<?php
try {
    $dbPath = "C:\\data\\Dashboard.accdb";
    echo "📂 Database path: $dbPath\n";
    
    if (!file_exists($dbPath)) {
        die("❌ File tidak ditemukan\n");
    }
    echo "✅ File ditemukan\n";
    
    $dsn = "odbc:Driver={Microsoft Access Driver (*.mdb, *.accdb)};Dbq=$dbPath;";
    $pdo = new PDO($dsn);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "✅ Koneksi berhasil!\n\n";
    
    // Query tabel Budget (gunakan TOP untuk Access, bukan LIMIT)
    $stmt = $pdo->query("SELECT TOP 10 * FROM Budget");
    
    echo "📊 Data dari tabel Budget:\n";
    echo str_repeat("=", 80) . "\n";
    
    $count = 0;
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $count++;
        echo "\nRecord #$count:\n";
        foreach ($row as $column => $value) {
            echo "  $column: $value\n";
        }
        echo str_repeat("-", 80) . "\n";
    }
    
    echo "\n✅ Total records: $count\n";
    
    // Bonus: Tampilkan struktur kolom
    echo "\n📋 Struktur kolom tabel Budget:\n";
    $stmt = $pdo->query("SELECT TOP 1 * FROM Budget");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row) {
        $columns = array_keys($row);
        foreach ($columns as $index => $column) {
            echo "  " . ($index + 1) . ". $column\n";
        }
    }
    
} catch(PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?>
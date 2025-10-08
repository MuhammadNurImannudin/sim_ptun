<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'database.php';

if (isset($pdo)) {
    echo "✅ Koneksi database BERHASIL!<br>";
    
    // Test query
    try {
        $stmt = $pdo->query("SHOW TABLES");
        $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        echo "Database: sim_ptun<br>";
        echo "Tabel yang ada:<br>";
        foreach ($tables as $table) {
            echo "- $table<br>";
        }
    } catch (PDOException $e) {
        echo "❌ Error: " . $e->getMessage();
    }
} else {
    echo "❌ Koneksi database GAGAL!";
}
?>
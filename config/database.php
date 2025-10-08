<?php
// Database configuration
$host = 'localhost';
$dbname = 'sim_ptun';  // Change this to your database name
$username = 'root';     // Default XAMPP username
$password = '';         // Default XAMPP password is empty

try {
    // Create PDO connection
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch(PDOException $e) {
    // Log the error
    error_log("Database Connection Error: " . $e->getMessage());
    
    // Display user-friendly error
    die("Database connection failed: " . $e->getMessage() . "<br>Please ensure:<br>
    1. MySQL is running in XAMPP<br>
    2. Database '$dbname' exists<br>
    3. Credentials are correct");
}
?>
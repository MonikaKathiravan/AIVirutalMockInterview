<?php
// Database connection settings
$host = "localhost";          // MySQL host
$dbname = "mock_interview";   // Your database name
$username = "root";           // Default XAMPP MySQL user
$password = "";               // Default XAMPP MySQL password (empty)
$port = 3307;                 // Change to 3306 if your MySQL runs on default port

try {
    // Create PDO connection
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Database connected successfully."; // Optional test
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>

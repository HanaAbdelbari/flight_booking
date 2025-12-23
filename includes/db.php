<?php
/**
 * Shared DB connection helper.
 * Using PDO for prepared statements.
 */
function getDB(): PDO {
    $host = 'localhost';
    $dbName = 'flight_booking';
    $user = 'root';
    $pass = '';

    try {
        // First, connect without database to check/create it
        $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Create database if not exists
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo->exec("USE `$dbName`");
        
        // Set fetch mode
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        
        return $pdo;
    } catch (PDOException $e) {
        die("Database connection failed: " . $e->getMessage() . "<br>Please run <a href='/flight_booking/database/quick_setup.php'>quick_setup.php</a> first.");
    }
}
?>



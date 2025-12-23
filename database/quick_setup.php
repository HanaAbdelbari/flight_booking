<?php
// http://localhost/flight_booking/database/quick_setup.php
// Reset DB to the new simplified schema.

$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'flight_booking';

try {
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "<h1>Database Setup (Complete Reset)</h1>";
    
    // Drop the entire database and recreate it
    echo "<p style='color:orange;'>⚠️ Dropping existing database (if exists)...</p>";
    $pdo->exec("DROP DATABASE IF EXISTS `$dbname`");
    echo "<p style='color:green;'>✓ Old database dropped</p>";
    
    echo "<p style='color:orange;'>Creating fresh database...</p>";
    $pdo->exec("CREATE DATABASE `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "<p style='color:green;'>✓ Database created</p>";
    
    $pdo->exec("USE `$dbname`");

    $pdo->exec("CREATE TABLE users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        tel VARCHAR(20),
        type ENUM('company', 'passenger') NOT NULL,
        balance DECIMAL(10,2) NOT NULL DEFAULT 0.00
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    echo "<p style='color:green;'>✓ Table 'users' created</p>";

    $pdo->exec("CREATE TABLE companies (
        user_id INT PRIMARY KEY,
        bio TEXT,
        address VARCHAR(255),
        location VARCHAR(100),
        logo VARCHAR(255),
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    echo "<p style='color:green;'>✓ Table 'companies' created</p>";

    $pdo->exec("CREATE TABLE passengers (
        user_id INT PRIMARY KEY,
        photo VARCHAR(255),
        passport_img VARCHAR(255),
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    echo "<p style='color:green;'>✓ Table 'passengers' created</p>";

    $pdo->exec("CREATE TABLE flights (
        id INT AUTO_INCREMENT PRIMARY KEY,
        flight_id VARCHAR(50) UNIQUE NOT NULL,
        company_id INT NOT NULL,
        name VARCHAR(100) NOT NULL,
        itinerary TEXT NOT NULL,
        fees DECIMAL(10,2) NOT NULL,
        max_passengers INT NOT NULL,
        start_time DATETIME NOT NULL,
        end_time DATETIME NOT NULL,
        status ENUM('completed', 'active') NOT NULL DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (company_id) REFERENCES companies(user_id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    echo "<p style='color:green;'>✓ Table 'flights' created</p>";

    $pdo->exec("CREATE TABLE bookings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        flight_id INT NOT NULL,
        passenger_id INT NOT NULL,
        status ENUM('pending', 'registered', 'cancelled') NOT NULL DEFAULT 'pending',
        payment_type ENUM('account', 'cash') NOT NULL,
        booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (flight_id) REFERENCES flights(id) ON DELETE CASCADE,
        FOREIGN KEY (passenger_id) REFERENCES passengers(user_id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    echo "<p style='color:green;'>✓ Table 'bookings' created</p>";

    $pdo->exec("CREATE TABLE messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        sender_id INT NOT NULL,
        receiver_id INT NOT NULL,
        content TEXT NOT NULL,
        time TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        is_read TINYINT DEFAULT 0,
        FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    echo "<p style='color:green;'>✓ Table 'messages' created</p>";

    echo "<hr><h2 style='color:green;'>✓ Schema reset successfully!</h2>";
    echo "<p><a href='../index.php' style='padding:10px 20px;background:#007bff;color:white;text-decoration:none;border-radius:5px;'>Go to Home</a></p>";
} catch (PDOException $e) {
    echo "<h2 style='color:red;'>Error:</h2>";
    echo "<p style='color:red;'>" . $e->getMessage() . "</p>";
    echo "<p>Make sure MySQL is running in XAMPP</p>";
}
?>

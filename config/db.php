<?php
function getDB() {
    $db = new PDO("mysql:host=localhost;dbname=flight_booking;charset=utf8mb4", "root", "");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $db;
}
?>
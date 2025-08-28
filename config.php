<?php
$host = 'localhost';
$dbname = 'fleet_management';
$username = 'root';
$password = '';

try {
    $conn = new mysqli($host, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Помилка підключення: " . $conn->connect_error);
    }
    $conn->set_charset("utf8");
} catch (Exception $e) {
    die("Помилка: " . $e->getMessage());
}
?>
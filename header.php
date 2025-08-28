<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$role = $_SESSION['role'];
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h2>Панель управління</h2>
            <ul class="nav-menu">
                <?php if ($role == 'dispatcher'): ?>
                    <li><a href="vehicles.php">Транспорт</a></li>
                    <li><a href="drivers.php">Водії</a></li>
                    <li><a href="maintenance.php">Обслуговування</a></li>
                    <li><a href="reports.php">Звіти</a></li>
                    <li><a href="register.php">Реєстрація</a></li>
                <?php elseif ($role == 'manager'): ?>
                    <li><a href="analytics.php">Аналітика</a></li>
                    <li><a href="fleet_status.php">Стан автопарку</a></li>
                <?php elseif ($role == 'driver'): ?>
                    <li><a href="driver_portal.php">Портал водія</a></li>
                <?php endif; ?>
                <li><a href="logout.php">Вийти</a></li>
            </ul>
        </div>
    </nav>
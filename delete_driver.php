<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'dispatcher') {
    header('Location: index.html');
    exit;
}

$driver_id = $_GET['id'];
$query = "UPDATE vehicles SET driver_id = NULL WHERE driver_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $driver_id);
$stmt->execute();

$query = "DELETE FROM users WHERE id = ? AND role = 'driver'";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $driver_id);
$stmt->execute();
header('Location: drivers.php');
?>
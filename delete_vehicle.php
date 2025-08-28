<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'dispatcher') {
    header('Location: index.php');
    exit;
}

$vehicle_id = $_GET['id'];
$query = "DELETE FROM vehicles WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $vehicle_id);
$stmt->execute();
header('Location: vehicles.php');
?>
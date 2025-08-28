<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'dispatcher') {
    header('Location: index.php');
    exit;
}

$vehicle_id = $_GET['id'];
$query = "SELECT * FROM vehicles WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $vehicle_id);
$stmt->execute();
$vehicle = $stmt->get_result()->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $brand = $_POST['brand'];
    $model = $_POST['model'];
    $year = $_POST['year'];
    $vin_code = $_POST['vin_code'];
    $license_plate = $_POST['license_plate'];

    $query = "UPDATE vehicles SET brand = ?, model = ?, year = ?, vin_code = ?, license_plate = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('ssissi', $brand, $model, $year, $vin_code, $license_plate, $vehicle_id);
    $stmt->execute();
    header('Location: vehicles.php');
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редагувати транспортний засіб</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h1>Редагувати транспортний засіб</h1>
        <form method="POST">
            <label for="brand">Марка:</label>
            <input type="text" id="brand" name="brand" value="<?php echo $vehicle['brand']; ?>" required>
            <label for="model">Модель:</label>
            <input type="text" id="model" name="model" value="<?php echo $vehicle['model']; ?>" required>
            <label for="year">Рік випуску:</label>
            <input type="number" id="year" name="year" value="<?php echo $vehicle['year']; ?>" required>
            <label for="vin_code">VIN-код:</label>
            <input type="text" id="vin_code" name="vin_code" value="<?php echo $vehicle['vin_code']; ?>" required>
            <label for="license_plate">Номерний знак:</label>
            <input type="text" id="license_plate" name="license_plate" value="<?php echo $vehicle['license_plate']; ?>" required>
            <button type="submit">Зберегти</button>
        </form>
        <a href="vehicles.php">Назад</a>
    </div>
</body>
</html>
<?php
session_start();
include 'header.php';
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'driver') {
    header('Location: index.html');
    exit;
}

$user_id = $_SESSION['user_id'];
$query = "SELECT v.* FROM vehicles v WHERE v.driver_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$vehicle = $stmt->get_result()->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['request_maintenance'])) {
    $description = $_POST['description'];
    $vehicle_id = $vehicle['id'];

    $query = "INSERT INTO maintenance_requests (vehicle_id, driver_id, description) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('iis', $vehicle_id, $user_id, $description);
    $stmt->execute();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_fuel'])) {
    $liters = $_POST['liters'];
    $cost = $_POST['cost'];
    $vehicle_id = $vehicle['id'];
    $date = date('Y-m-d');

    $query = "INSERT INTO fuel_expenses (vehicle_id, date, liters, cost) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('isdd', $vehicle_id, $date, $liters, $cost);
    $stmt->execute();
}

$query = "SELECT * FROM maintenance_requests WHERE driver_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$requests = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Портал водія</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h1>Портал водія</h1>
        <?php if ($vehicle): ?>
            <h2>Ваш транспортний засіб</h2>
            <p>Марка: <?php echo $vehicle['brand']; ?></p>
            <p>Модель: <?php echo $vehicle['model']; ?></p>
            <p>Рік: <?php echo $vehicle['year']; ?></p>
            <p>VIN-код: <?php echo $vehicle['vin_code']; ?></p>
            <p>Номерний знак: <?php echo $vehicle['license_plate']; ?></p>

            <h2>Додати витрати на паливо</h2>
            <form method="POST">
                <label for="liters">Літри:</label>
                <input type="number" step="0.01" id="liters" name="liters" required>
                <label for="cost">Вартість:</label>
                <input type="number" step="0.01" id="cost" name="cost" required>
                <button type="submit" name="add_fuel">Додати</button>
            </form>

            <h2>Запит на технічне обслуговування</h2>
            <form method="POST">
                <label for="description">Опис:</label>
                <textarea id="description" name="description" required></textarea>
                <button type="submit" name="request_maintenance">Надіслати запит</button>
            </form>

            <h2>Ваші запити</h2>
            <table>
                <tr>
                    <th>Опис</th>
                    <th>Статус</th>
                </tr>
                <?php while ($request = $requests->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $request['description']; ?></td>
                        <td><?php echo $request['status']; ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <p>Транспортний засіб не закріплено.</p>
        <?php endif; ?>
        <a href="dashboard.php">Назад</a>
    </div>
</body>
</html>
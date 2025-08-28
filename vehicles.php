<?php
session_start();
require_once 'config.php';
include 'header.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'dispatcher') {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_vehicle'])) {
    $brand = $_POST['brand'];
    $model = $_POST['model'];
    $year = $_POST['year'];
    $vin_code = $_POST['vin_code'];
    $license_plate = $_POST['license_plate'];

    $query = "INSERT INTO vehicles (brand, model, year, vin_code, license_plate) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('ssiss', $brand, $model, $year, $vin_code, $license_plate);
    $stmt->execute();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_mileage'])) {
    $vehicle_id = $_POST['vehicle_id'];
    $mileage = $_POST['mileage'];
    $date = date('Y-m-d');

    $query = "INSERT INTO mileage (vehicle_id, date, mileage) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('isi', $vehicle_id, $date, $mileage);
    $stmt->execute();
}

$query = "SELECT v.*, MAX(m.mileage) as current_mileage FROM vehicles v LEFT JOIN mileage m ON v.id = m.vehicle_id GROUP BY v.id";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управління транспортними засобами</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h1>Управління транспортними засобами</h1>
        <h2>Додати транспортний засіб</h2>
        <form method="POST">
            <label for="brand">Марка:</label>
            <input type="text" id="brand" name="brand" required>
            <label for="model">Модель:</label>
            <input type="text" id="model" name="model" required>
            <label for="year">Рік випуску:</label>
            <input type="number" id="year" name="year" required>
            <label for="vin_code">VIN-код:</label>
            <input type="text" id="vin_code" name="vin_code" required>
            <label for="license_plate">Номерний знак:</label>
            <input type="text" id="license_plate" name="license_plate" required>
            <button type="submit" name="add_vehicle">Додати</button>
        </form>

        <h2>Додати пробіг</h2>
        <form method="POST">
            <label for="vehicle_id">Транспортний засіб:</label>
            <select id="vehicle_id" name="vehicle_id" required>
                <?php
                $vehicles = $conn->query("SELECT id, brand, model FROM vehicles");
                while ($vehicle = $vehicles->fetch_assoc()): ?>
                    <option value="<?php echo $vehicle['id']; ?>"><?php echo $vehicle['brand'] . ' ' . $vehicle['model']; ?></option>
                <?php endwhile; ?>
            </select>
            <label for="mileage">Пробіг (км):</label>
            <input type="number" id="mileage" name="mileage" required>
            <button type="submit" name="add_mileage">Додати</button>
        </form>

        <h2>Список транспортних засобів</h2>
        <table>
            <tr>
                <th>Марка</th>
                <th>Модель</th>
                <th>Рік</th>
                <th>VIN-код</th>
                <th>Номерний знак</th>
                <th>Пробіг</th>
                <th>Дії</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['brand']; ?></td>
                    <td><?php echo $row['model']; ?></td>
                    <td><?php echo $row['year']; ?></td>
                    <td><?php echo $row['vin_code']; ?></td>
                    <td><?php echo $row['license_plate']; ?></td>
                    <td><?php echo $row['current_mileage'] ?: 'Немає даних'; ?> км</td>
                    <td>
                        <a href="edit_vehicle.php?id=<?php echo $row['id']; ?>">Редагувати</a>
                        <a href="delete_vehicle.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Ви впевнені?')">Видалити</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
        <a href="dashboard.php">Назад</a>
    </div>
</body>
</html>
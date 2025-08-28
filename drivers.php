<?php
session_start();
require_once 'config.php';
include 'header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'dispatcher') {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_driver'])) {
    $username = $_POST['username'];
    $full_name = $_POST['full_name'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $vehicle_id = $_POST['vehicle_id'] ? $_POST['vehicle_id'] : null;

    $query = "INSERT INTO users (username, password, role, full_name) VALUES (?, ?, 'driver', ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('sss', $username, $password, $full_name);
    $stmt->execute();
    $driver_id = $conn->insert_id;

    if ($vehicle_id) {
        $query = "UPDATE vehicles SET driver_id = ? WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('ii', $driver_id, $vehicle_id);
        $stmt->execute();
    }
}

$query = "SELECT u.id, u.full_name, v.brand, v.model FROM users u LEFT JOIN vehicles v ON u.id = v.driver_id WHERE u.role = 'driver'";
$drivers = $conn->query($query);

$query = "SELECT id, brand, model FROM vehicles WHERE driver_id IS NULL";
$vehicles = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управління водіями</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h1>Управління водіями</h1>
        <form method="POST">
            <label for="username">Логін:</label>
            <input type="text" id="username" name="username" required>
            <label for="full_name">ПІБ:</label>
            <input type="text" id="full_name" name="full_name" required>
            <label for="password">Пароль:</label>
            <input type="password" id="password" name="password" required>
            <label for="vehicle_id">Транспортний засіб:</label>
            <select id="vehicle_id" name="vehicle_id">
                <option value="">Не закріплено</option>
                <?php while ($vehicle = $vehicles->fetch_assoc()): ?>
                    <option value="<?php echo $vehicle['id']; ?>"><?php echo $vehicle['brand'] . ' ' . $vehicle['model']; ?></option>
                <?php endwhile; ?>
            </select>
            <button type="submit" name="add_driver">Додати</button>
        </form>

        <h2>Список водіїв</h2>
        <table>
            <tr>
                <th>ПІБ</th>
                <th>Транспортний засіб</th>
                <th>Дії</th>
            </tr>
            <?php while ($driver = $drivers->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $driver['full_name']; ?></td>
                    <td><?php echo $driver['brand'] ? $driver['brand'] . ' ' . $driver['model'] : 'Не закріплено'; ?></td>
                    <td>
                        <a href="edit_driver.php?id=<?php echo $driver['id']; ?>">Редагувати</a>
                        <a href="delete_driver.php?id=<?php echo $driver['id']; ?>" onclick="return confirm('Ви впевнені?')">Видалити</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
        <a href="dashboard.php">Назад</a>
    </div>
</body>
</html>
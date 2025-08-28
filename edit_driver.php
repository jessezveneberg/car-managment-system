<?php
session_start();
require_once 'config.php';
include 'header.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'dispatcher') {
    header('Location: index.html');
    exit;
}

$driver_id = $_GET['id'];
$query = "SELECT * FROM users WHERE id = ? AND role = 'driver'";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $driver_id);
$stmt->execute();
$driver = $stmt->get_result()->fetch_assoc();

$query = "SELECT id, brand, model FROM vehicles WHERE driver_id IS NULL OR driver_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $driver_id);
$stmt->execute();
$vehicles = $stmt->get_result();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = $_POST['full_name'];
    $vehicle_id = $_POST['vehicle_id'] ? $_POST['vehicle_id'] : null;
    $password = $_POST['password'] ? password_hash($_POST['password'], PASSWORD_DEFAULT) : $driver['password'];

    $query = "UPDATE users SET full_name = ?, password = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('ssi', $full_name, $password, $driver_id);
    $stmt->execute();

    $query = "UPDATE vehicles SET driver_id = NULL WHERE driver_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $driver_id);
    $stmt->execute();

    if ($vehicle_id) {
        $query = "UPDATE vehicles SET driver_id = ? WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('ii', $driver_id, $vehicle_id);
        $stmt->execute();
    }
    header('Location: drivers.php');
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редагувати водія</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h1>Редагувати водія</h1>
        <form method="POST">
            <label for="full_name">ПІБ:</label>
            <input type="text" id="full_name" name="full_name" value="<?php echo $driver['full_name']; ?>" required>
            <label for="password">Новий пароль (залиште порожнім, якщо не змінювати):</label>
            <input type="password" id="password" name="password">
            <label for="vehicle_id">Транспортний засіб:</label>
            <select id="vehicle_id" name="vehicle_id">
                <option value="">Не закріплено</option>
                <?php while ($vehicle = $vehicles->fetch_assoc()): ?>
                    <option value="<?php echo $vehicle['id']; ?>" <?php if ($vehicle['id'] == $driver['vehicle_id']) echo 'selected'; ?>>
                        <?php echo $vehicle['brand'] . ' ' . $vehicle['model']; ?>
                    </option>
                <?php endwhile; ?>
            </select>
            <button type="submit">Зберегти</button>
        </form>
        <a href="drivers.php">Назад</a>
    </div>
</body>
</html>
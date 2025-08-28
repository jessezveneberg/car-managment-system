<?php
session_start();
require_once 'config.php';
include 'header.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'dispatcher') {
    header('Location: index.html');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_maintenance'])) {
    $vehicle_id = $_POST['vehicle_id'];
    $date = $_POST['date'];
    $description = $_POST['description'];
    $cost = $_POST['cost'];

    $query = "INSERT INTO maintenance (vehicle_id, date, description, cost) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('issd', $vehicle_id, $date, $description, $cost);
    $stmt->execute();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_request'])) {
    $request_id = $_POST['request_id'];
    $status = $_POST['status'];

    $query = "UPDATE maintenance_requests SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('si', $status, $request_id);
    $stmt->execute();
}

$query = "SELECT m.*, v.brand, v.model FROM maintenance m JOIN vehicles v ON m.vehicle_id = v.id";
$maintenance = $conn->query($query);

$query = "SELECT mr.*, v.brand, v.model, u.full_name FROM maintenance_requests mr JOIN vehicles v ON mr.vehicle_id = v.id JOIN users u ON mr.driver_id = u.id";
$requests = $conn->query($query);

$query = "SELECT id, brand, model FROM vehicles";
$vehicles = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Технічне обслуговування</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h1>Технічне обслуговування</h1>
        <h2>Додати обслуговування</h2>
        <form method="POST">
            <label for="vehicle_id">Транспортний засіб:</label>
            <select id="vehicle_id" name="vehicle_id" required>
                <?php while ($vehicle = $vehicles->fetch_assoc()): ?>
                    <option value="<?php echo $vehicle['id']; ?>"><?php echo $vehicle['brand'] . ' ' . $vehicle['model']; ?></option>
                <?php endwhile; ?>
            </select>
            <label for="date">Дата:</label>
            <input type="date" id="date" name="date" required>
            <label for="description">Опис:</label>
            <textarea id="description" name="description" required></textarea>
            <label for="cost">Вартість:</label>
            <input type="number" step="0.01" id="cost" name="cost" required>
            <button type="submit" name="add_maintenance">Додати</button>
        </form>

        <h2>Історія обслуговування</h2>
        <table>
            <tr>
                <th>Транспортний засіб</th>
                <th>Дата</th>
                <th>Опис</th>
                <th>Вартість</th>
            </tr>
            <?php while ($record = $maintenance->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $record['brand'] . ' ' . $record['model']; ?></td>
                    <td><?php echo $record['date']; ?></td>
                    <td><?php echo $record['description']; ?></td>
                    <td><?php echo $record['cost']; ?> грн</td>
                </tr>
            <?php endwhile; ?>
        </table>

        <h2>Запити на обслуговування</h2>
        <table>
            <tr>
                <th>Транспортний засіб</th>
                <th>Водій</th>
                <th>Опис</th>
                <th>Статус</th>
                <th>Дії</th>
            </tr>
            <?php while ($request = $requests->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $request['brand'] . ' ' . $request['model']; ?></td>
                    <td><?php echo $request['full_name']; ?></td>
                    <td><?php echo $request['description']; ?></td>
                    <td><?php echo $request['status']; ?></td>
                    <td>
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="request_id" value="<?php echo $request['id']; ?>" style="color: black;">
                            <select name="status">
                                <option value="pending" <?php if ($request['status'] == 'pending') echo 'selected'; ?>>Очікує</option>
                                <option value="approved" <?php if ($request['status'] == 'approved') echo 'selected'; ?>>Підтверджено</option>
                                <option value="rejected" <?php if ($request['status'] == 'rejected') echo 'selected'; ?>>Відхилено</option>
                            </select>
                            <button type="submit" name="update_request">Оновити</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
        <a href="dashboard.php">Назад</a>
    </div>
</body>
</html>
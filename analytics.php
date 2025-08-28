<?php
session_start();
require_once 'config.php';
include 'header.php';


if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'manager') {
    header('Location: index.html');
    exit;
}

$query = "SELECT v.brand, v.model, SUM(f.cost) as total_fuel_cost, SUM(m.cost) as total_maintenance_cost
          FROM vehicles v
          LEFT JOIN fuel_expenses f ON v.id = f.vehicle_id
          LEFT JOIN maintenance m ON v.id = m.vehicle_id
          GROUP BY v.id";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Аналітика витрат</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h1>Аналітика витрат</h1>
        <table>
            <tr>
                <th>Марка</th>
                <th>Модель</th>
                <th>Витрати на паливо</th>
                <th>Витрати на обслуговування</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['brand']; ?></td>
                    <td><?php echo $row['model']; ?></td>
                    <td><?php echo $row['total_fuel_cost'] ?: 0; ?> грн</td>
                    <td><?php echo $row['total_maintenance_cost'] ?: 0; ?> грн</td>
                </tr>
            <?php endwhile; ?>
        </table>
        <a href="dashboard.php">Назад</a>
    </div>
</body>
</html>
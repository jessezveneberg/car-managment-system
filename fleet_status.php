<?php
session_start();
require_once 'config.php';
include 'header.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'manager') {
    header('Location: index.html');
    exit;
}

$query = "SELECT v.*, MAX(m.mileage) as current_mileage 
          FROM vehicles v 
          LEFT JOIN mileage m ON v.id = m.vehicle_id 
          GROUP BY v.id";
$vehicles = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Стан автопарку</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h1>Стан автопарку</h1>
        <table>
            <tr>
                <th>Марка</th>
                <th>Модель</th>
                <th>Рік</th>
                <th>Пробіг</th>
                <th>Рекомендація</th>
            </tr>
            <?php while ($vehicle = $vehicles->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $vehicle['brand']; ?></td>
                    <td><?php echo $vehicle['model']; ?></td>
                    <td><?php echo $vehicle['year']; ?></td>
                    <td><?php echo $vehicle['current_mileage'] ?: 'Немає даних'; ?> км</td>
                    <td>
                        <?php
                        $age = date('Y') - $vehicle['year'];
                        $mileage = $vehicle['current_mileage'] ?: 0;
                        if ($age > 10 || $mileage > 200000) {
                            echo 'Рекомендується оновлення';
                        } else {
                            echo 'Нормальний стан';
                        }
                        ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
        <a href="dashboard.php">Назад</a>
    </div>
</body>
</html>
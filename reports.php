<?php
session_start();
require_once 'config.php';
include 'header.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'dispatcher') {
    header('Location: index.html');
    exit;
}

$report_type = $_POST['report_type'] ?? 'fuel';
$start_date = $_POST['start_date'] ?? date('Y-m-d', strtotime('-30 days'));
$end_date = $_POST['end_date'] ?? date('Y-m-d');

if ($report_type == 'fuel') {
    $query = "SELECT v.brand, v.model, f.date, f.liters, f.cost 
              FROM fuel_expenses f 
              JOIN vehicles v ON f.vehicle_id = v.id 
              WHERE f.date BETWEEN ? AND ?";
} else {
    $query = "SELECT v.brand, v.model, m.date, m.description, m.cost 
              FROM maintenance m 
              JOIN vehicles v ON m.vehicle_id = v.id 
              WHERE m.date BETWEEN ? AND ?";
}

$stmt = $conn->prepare($query);
$stmt->bind_param('ss', $start_date, $end_date);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Звіти</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h1>Звіти</h1>
        <form method="POST">
            <label for="report_type">Тип звіту:</label>
            <select id="report_type" name="report_type" style="color: black;">
                <option value="fuel" <?php if ($report_type == 'fuel') echo 'selected'; ?>>Витрати на паливо</option>
                <option value="maintenance" <?php if ($report_type == 'maintenance') echo 'selected'; ?>>Технічне обслуговування</option>
            </select>
            <label for="start_date">Дата початку:</label>
            <input type="date" id="start_date" name="start_date" value="<?php echo $start_date; ?>" required>
            <label for="end_date">Дата закінчення:</label>
            <input type="date" id="end_date" name="end_date" value="<?php echo $end_date; ?>" required>
            <button type="submit">Сформувати</button>
        </form>

        <h2>Результати звіту</h2>
        <table>
            <tr>
                <th>Транспортний засіб</th>
                <th>Дата</th>
                <?php if ($report_type == 'fuel'): ?>
                    <th>Літри</th>
                    <th>Вартість</th>
                <?php else: ?>
                    <th>Опис</th>
                    <th>Вартість</th>
                <?php endif; ?>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['brand'] . ' ' . $row['model']; ?></td>
                    <td><?php echo $row['date']; ?></td>
                    <?php if ($report_type == 'fuel'): ?>
                        <td><?php echo $row['liters']; ?></td>
                        <td><?php echo $row['cost']; ?> грн</td>
                    <?php else: ?>
                        <td><?php echo $row['description']; ?></td>
                        <td><?php echo $row['cost']; ?> грн</td>
                    <?php endif; ?>
                </tr>
            <?php endwhile; ?>
        </table>
        <a href="dashboard.php">Назад</a>
    </div>
</body>
</html>
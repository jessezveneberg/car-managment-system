<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $full_name = $_POST['full_name'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = $_POST['role'];

    if ($password !== $confirm_password) {
        $error = "Паролі не збігаються!";
    } else {
        $query = "SELECT id FROM users WHERE username = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('s', $username);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $error = "Користувач із таким логіном уже існує!";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $query = "INSERT INTO users (username, password, role, full_name) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($query);
            $stmt->bind_param('ssss', $username, $hashed_password, $role, $full_name);
            if ($stmt->execute()) {
                if (isset($_SESSION['user_id'])) {
                    header('Location: dashboard.php');
                } else {
                    header('Location: index.php?message=' . urlencode("Реєстрація успішна! Увійдіть, щоб продовжити."));
                }
                exit;
            } else {
                $error = "Помилка реєстрації!";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Реєстрація - Система управління автопарком</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
</head>
<body>
    <div class="container">
        <h1>Реєстрація нового користувача</h1>
        <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>
        <?php if (isset($_GET['message'])) echo "<div class='success'>" . urldecode($_GET['message']) . "</div>"; ?>
        <form id="registerForm" action="register.php" method="POST">
            <label for="username">Логін:</label>
            <input type="text" id="username" name="username" required>
            <label for="full_name">ПІБ:</label>
            <input type="text" id="full_name" name="full_name" required>
            <label for="password">Пароль:</label>
            <input type="password" id="password" name="password" required>
            <label for="confirm_password">Підтвердження пароля:</label>
            <input type="password" id="confirm_password" name="confirm_password" required>
            <label for="role">Роль:</label>
     <select id="role" name="role" required style="color: black;">
    <option value="dispatcher">Диспетчер</option>
    <option value="manager">Керівник</option>
    <option value="driver">Водій</option>
</select>
            <button type="submit">Зареєструвати</button>
        </form>
        <a href="index.php">Повернутися до входу</a>
    </div>
    <script src="script.js" defer></script>
</body>
</html>
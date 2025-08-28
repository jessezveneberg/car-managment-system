<?php
session_start();

// Перевірка, чи користувач авторизований
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header('Location: index.php');
    exit;
}

include 'header.php';

$errors = [];
$success = '';

// Підключення до бази даних
require_once 'config.php';

// Отримання даних користувача
$user_id = mysqli_real_escape_string($conn, $_SESSION['user_id']);
$query = "SELECT username, role FROM users WHERE id = '$user_id'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    session_destroy();
    header('Location: index.php');
    exit;
}

// Обробка зміни ролі
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selected_role = $_POST['role'] ?? '';

    if (!empty($selected_role)) {
        $selected_role = mysqli_real_escape_string($conn, $selected_role);
        // Перевірка, чи роль існує в базі
        $query = "SELECT role FROM users WHERE id = '$user_id' AND role = '$selected_role'";
        $result = mysqli_query($conn, $query);
        if (mysqli_num_rows($result) > 0) {
            $_SESSION['role'] = $selected_role;
            $success = "Роль успішно змінено на: " . htmlspecialchars($selected_role);
        } else {
            $errors[] = "Ви не можете обрати цю роль.";
        }
    } else {
        $errors[] = "Будь ласка, оберіть роль.";
    }
}

// Визначення контенту залежно від ролі
$role = $_SESSION['role'];
$welcome_message = "Вітаємо, {$user['username']} (" . htmlspecialchars($role) . ")!";
$content = '';
switch ($role) {
    case 'dispatcher':
        $content = "<p>Тут ви можете керувати маршрутами та завданнями водіїв.</p>";
        break;
    case 'manager':
        $content = "<p>Тут ви можете переглядати звіти та керувати командою.</p>";
        break;
    case 'driver':
        $content = "<p>Тут ви можете переглядати ваші маршрути та завдання.</p>";
        break;
    default:
        $content = "<p>Ваша роль не визначена. Зв'яжіться з адміністратором.</p>";
}
?>

<div class="container">
    <h1><?php echo htmlspecialchars($welcome_message); ?></h1>
    <?php if (!empty($errors)): ?>
        <div class="error">
            <?php foreach ($errors as $error): ?>
                <p><?php echo htmlspecialchars($error); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>
  
    <div class="dashboard-content">
        <?php echo $content; ?>
    </div>
 </div>

<style>
.container {
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
}
.form-group {
    margin-bottom: 15px;
}
label {
    display: block;
    margin-bottom: 5px;
}
select {
    width: 100%;
    padding: 8px;
    box-sizing: border-box;
}
button {
    padding: 10px 20px;
    background-color: #007bff;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}
button:hover {
    background-color: #0056b3;
}
.error {
    color: red;
    margin-bottom: 15px;
}
.success {
    color: green;
    margin-bottom: 15px;
}
.dashboard-content {
    margin-bottom: 20px;
}
.btn {
    display: inline-block;
    padding: 10px 20px;
    background-color: #dc3545;
    color: white;
    text-decoration: none;
    border-radius: 5px;
}
.btn:hover {
    background-color: #c82333;
}
</style>
</body>
</html>
<?php
require '../frontend/admin-auth.php';
require '../base/db.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();

if (!$user) {
    die("Пользователь не найден.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $role = $_POST['role'];
    $password = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_BCRYPT) : $user['password'];

    // Обновление данных пользователя
    $stmt = $pdo->prepare("UPDATE users SET username = ?, password = ?, role = ? WHERE id = ?");
    $stmt->execute([$username, $password, $role, $id]);

    header('Location: users.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактировать пользователя</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <?php include '../frontend/header.php'; ?>

    <main>
        <div class="container">
            <h1>Редактировать пользователя</h1>
            <form method="POST">
                <label for="username">Имя пользователя:</label>
                <input type="text" id="username" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>
                <label for="password">Новый пароль (оставьте пустым, чтобы не изменять):</label>
                <input type="password" id="password" name="password">
                <label for="role">Роль:</label>
                <select id="role" name="role" required>
                    <option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>>Пользователь</option>
                    <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Администратор</option>
                </select>
                <button type="submit">Сохранить</button>
            </form>
        </div>
    </main>

    <?php include '../frontend/footer.php'; ?>
</body>
</html>
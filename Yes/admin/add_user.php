<?php
require '../frontend/admin-auth.php';
require '../base/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $role = $_POST['role'];

    // Проверка, существует ли пользователь с таким именем
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user) {
        echo "Пользователь с таким именем уже существует.";
    } else {
        // Добавление нового пользователя
        $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        $stmt->execute([$username, $password, $role]);

        header('Location: users.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добавить пользователя</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <?php include '../frontend/header.php'; ?>

    <main>
        <div class="container">
            <h1>Добавить пользователя</h1>
            <form method="POST">
                <label for="username">Имя пользователя:</label>
                <input type="text" id="username" name="username" required>
                <label for="password">Пароль:</label>
                <input type="password" id="password" name="password" required>
                <label for="role">Роль:</label>
                <select id="role" name="role" required>
                    <option value="user">Пользователь</option>
                    <option value="admin">Администратор</option>
                </select>
                <button type="submit">Добавить</button>
            </form>
        </div>
    </main>

    <?php include '../frontend/footer.php'; ?>
</body>
</html>
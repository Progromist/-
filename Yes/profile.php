<?php
session_start();
require 'auth.php'; // Проверка авторизации
require 'base/db.php';

// Получение данных пользователя
$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    die("Пользователь не найден.");
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Профиль пользователя</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <?php include 'frontend/header.php'; ?>

    <main>
        <div class="container">
            <h1>Профиль пользователя</h1>
            <div class="profile-info">
                <p><strong>Имя пользователя:</strong> <?= htmlspecialchars($user['username']) ?></p>
                <p><strong>Дата регистрации:</strong> <?= date('d.m.Y H:i', strtotime($user['created_at'])) ?></p>
                <p><strong>Роль:</strong> <?= $user['role'] === 'admin' ? 'Администратор' : 'Пользователь' ?></p>
            </div>
            <a href="logout.php" class="btn">Выйти</a>
        </div>
    </main>

    <?php include 'frontend/footer.php'; ?>
</body>
</html>
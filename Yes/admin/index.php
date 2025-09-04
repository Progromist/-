<?php
session_start();
require '../frontend/admin-auth.php';
require '../base/db.php';
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Панель администратора</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <?php include '../frontend/header.php'; ?>

    <main>
        <div class="panelAdmin">
            <h1>Панель администратора</h1>  

                <ul>
                <li><a href="orders.php">Управление заказми</a></li>
                    <li><a href="products.php">Добавление товаров со склада</a></li>
                    <li><a href="users.php">Управление пользователями</a></li>
                    <li><a href="logout.php">Выйти</a></li> <!-- Кнопка выхода -->
                </ul>
        </div>
    </main>

    <?php include '../frontend/footer.php'; ?>
</body>
</html>
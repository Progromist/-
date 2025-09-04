<?php
session_start();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Магазин игрушек</title>
    <link rel="stylesheet" href="css/headerfoteer.css">
    <style>
        .container a {
    color:rgb(255, 255, 255);
    text-decoration: none;
    transition: color 0.3s ease;
}

.container a:hover {
    color:rgb(0, 0, 0);
}
header {
    position: sticky;
    top: 0;
    background-color: #333; /* Цвет фона */
    z-index: 1000; /* Чтобы header был поверх других элементов */
    
}
.header-image {
  position: absolute; /* Абсолютное позиционирование */
     /* Выравнивание по левому краю */
  top: 50%; /* Выравнивание по вертикали */
  transform: translateY(-50%); /* Смещение для точного выравнивания */
  height: 80%; /* Высота картинки (настройте под свои нужды) */

  margin-left: 400px; /* Смещение изображения вправо */
}


        </style>
</head>
<body>
    <header>
        
    <img src="Image/image11.png" class="header-image"  style="justify-content: center";>
        <div class="container">
            
            <h1>Магазин мягких игрушек</h1>
            <nav>
                <ul>
                    <!-- Главная страница отображается для всех -->
                    <li><a href="../index.php">Главная</a></li>

                    <?php if (isset($_SESSION['user_id'])): ?>
                       
                        <!-- Для авторизованных пользователей -->
                        <?php if ($_SESSION['role'] === 'admin'): ?>
                            <!-- Для администратора -->
                            <li><a href="../admin/index.php">Админка</a></li>
                            
                        <?php else: ?>
                            <!-- Для обычного пользователя -->
                            <li><a href="cart.php">Корзина</a></li>
                            <li><a href="orders.php">Мои заказы</a></li>
                        <?php endif; ?>

                        <!-- Профиль отображается для всех авторизованных пользователей -->
                        <li><a href="../profile.php">Профиль</a></li>
                    
                    <?php else: ?>
                        <!-- Для неавторизованных пользователей (гостей) -->
                        <li><a href="login.php">Авторизация</a></li>
                        <li><a href="register.php">Регистрация</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>
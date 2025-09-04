<?php
session_start();
require 'base/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Поиск пользователя в базе данных
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // Успешная авторизация
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        // Перенаправление в админку, если пользователь — администратор
        if ($user['role'] === 'admin') {
            header('Location: admin/index.php');
        } else {
            header('Location: profile.php');
        }
        exit;
    } else {
        echo "Неверное имя пользователя или пароль.";
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Авторизация</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
        .container-login{
    background: #fff;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid #e0e0e0;
    width: 100%;
    max-width: 400px;
    text-align: center;
    margin: 0 auto;
}

/* Заголовок */
.container h1 {
    margin-bottom: 20px;
    font-size: 2em;
    color: #fff;
}

/* Стили для формы */
form {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

/* Стили для label */
form label {
    font-size: 1em;
    color: black;
    text-align: left;
}

/* Стили для input */
form input {
    padding: 10px;
    border: none;
    border-radius: 5px;
    background: rgba(180, 170, 170, 0.2);
    color: black;
    font-size: 1em;
   
}



/* Стили для кнопки */
form button {
    padding: 10px;
    border: none;
    border-radius: 5px;
    background: #2575fc;
    color: #fff;
    font-size: 1em;
    cursor: pointer;
    
}

form button:hover {
    background: #1a5bbf;
}

/* Стили для ссылки */
.container p {
    margin-top: 15px;
    font-size: 0.9em;
    color: #fff;
}

        </style>
</head>
<body>
    <?php include 'frontend/header.php'; ?>

    <main>
        <div class="container-login">
            <h1>Авторизация</h1>
            <form method="POST">
                <label for="username">Имя пользователя:</label>
                <input type="text" id="username" name="username" required>
                <label for="password">Пароль:</label>
                <input type="password" id="password" name="password" required>
                <button type="submit">Войти</button>
            </form>
            <p>Нет аккаунта? <a href="register.php">Зарегистрируйтесь</a></p>
        </div>
    </main>

    <?php include 'frontend/footer.php'; ?>
</body>
</html>
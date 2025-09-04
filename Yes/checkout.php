<?php
session_start();
require 'base/db.php';
require 'auth.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $delivery_date = $_POST['delivery_date'];
    $total_amount = $_POST['total_amount'];

    // Создание заказа
    $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, delivery_date) VALUES (?, ?, ?)");
    $stmt->execute([$_SESSION['user_id'], $total_amount, $delivery_date]);

    // Очистка корзины
    $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);

    header('Location: profile.php');
    exit;
}

// Получение суммы заказа из корзины
$stmt = $pdo->prepare("SELECT SUM(products.price * cart.quantity) as total FROM cart JOIN products ON cart.product_id = products.id WHERE cart.user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$total_amount = $stmt->fetch()['total'];
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Оформление заказа</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <?php include 'frontend/header.php'; ?>

    <main>
        <div class="container">
            <h1>Оформление заказа</h1>
            <form method="POST">
                <label for="delivery_date">Дата доставки:</label>
                <input type="date" id="delivery_date" name="delivery_date" required>
                <input type="hidden" name="total_amount" value="<?= $total_amount ?>">
                <p>Общая сумма: <?= $total_amount ?> руб.</p>
                <button onclick="alert('Заказ успешно оформлен')" type="submit">Оформить заказ </button>
            </form>
        </div>
    </main>

    <?php include 'frontend/footer.php'; ?>
</body>
</html>
<?php
session_start();
require 'base/db.php';
require 'auth.php';

// Получение товаров в корзине
$stmt = $pdo->prepare("
    SELECT cart.id as cart_id, cart.quantity, products.id, products.name, products.price, products.image 
    FROM cart 
    JOIN products ON cart.product_id = products.id 
    WHERE cart.user_id = ?
");
$stmt->execute([$_SESSION['user_id']]);

$cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = 0;
foreach ($cart_items as $item) {
    $total += $item['price'] * $item['quantity'];
}

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Корзина</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
        /* Основные стили для контейнера корзины */
.container-cart {
    max-width: 600px;
    margin: 0 auto;
    padding: 10px;
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    border: 1px solid #e0e0e0;
}
/* Управление количеством */
.cart-quantity {
    display: flex;
    align-items: center;
    gap: 10px;
}
        </style>
</head>
<body>
    <?php include 'frontend/header.php'; ?>

    <main>
        <div class="container-cart">
            <h1>Корзина</h1>
            <?php if (empty($cart_items)): ?>
                <p>Ваша корзина пуста.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Товар</th>
                            <th>Количество</th>
                            <th>Цена</th>
                            <th>Итого</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart_items as $item): ?>
                            <tr>
                                <td>
                                    <img src="images/<?= $item['image'] ?>" alt="<?= $item['name'] ?>" width="50">
                                    <?= $item['name'] ?>
                                </td>
                                <td>
                                    <form method="POST" action="update_cart.php" style="display:inline;">
                                        <input type="hidden" name="cart_id" value="<?= $item['cart_id'] ?>">
                                        <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="1" style="width: 60px;">
                                        <button type="submit">Обновить</button>
                                    </form>
                                </td>
                                <td><?= $item['price'] ?> руб.</td>
                                <td><?= $item['price'] * $item['quantity'] ?> руб.</td>
                                <td>
                                    <a href="remove_from_cart.php?id=<?= $item['cart_id'] ?>" onclick="return confirm('Вы уверены?')">Удалить</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3">Общая сумма:</td>
                            <td><?= $total ?> руб.</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
                <a href="checkout.php" class="btn">Оформить заказ</a>             
            <?php endif; ?>
        </div>
    </main>

    <?php include 'frontend/footer.php'; ?>
</body>
</html>
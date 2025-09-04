<?php
require 'base/db.php';

// Получение списка товаров
$stmt = $pdo->query("SELECT * FROM products");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Получение количества товаров в корзине (для зарегистрированных пользователей)
$cart_count = 0;
if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT SUM(quantity) as total FROM cart WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $cart_count = $stmt->fetch()['total'] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Главная страница</title>
    <link rel="stylesheet" href="css/styles1.css">
    <style>
        

.product {
   
    padding: 15px;
    text-align: center;

    background: #fff;
    border: 1px solid #e0e0e0;
    border-radius: 10px;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}
    </style>
</head>
<body>
    <?php include 'frontend/header.php'; ?>

    <main>
        <div class="container">
            <h1>Товары</h1>
            
            <div class="products-grid">
                <?php foreach ($products as $product): ?>
                    <div class="product">
                        <img src="images/<?= $product['image'] ?>" >
                        <h2><?= htmlspecialchars($product['name']) ?></h2>
                        <p><?= htmlspecialchars($product['description']) ?></p>
                        <p>Цена: <?= $product['price'] ?> руб.</p>
                        <p>Количество: <?= $product['quantity'] ?></p>
                        <a href="product.php?id=<?= $product['id'] ?>">Подробнее</a>
                        
                        
                      
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </main>

    <?php include 'frontend/footer.php'; ?>
</body>
</html>
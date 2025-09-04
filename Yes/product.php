<?php
session_start();
require 'base/db.php';

$product_id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    die("Товар не найден.");
}

// Получение отзывов
$stmt = $pdo->prepare("
    SELECT reviews.*, users.username 
    FROM reviews 
    JOIN users ON reviews.user_id = users.id 
    WHERE product_id = ?
    ORDER BY created_at DESC
");
$stmt->execute([$product_id]);
$reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $product['name'] ?></title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
    .container-product {
    max-width: 600px;
    margin: 0 ;
    padding: 10px;
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    border: 1px solid #e0e0e0;
}
</style>
</head>
<body>
    <?php include 'frontend/header.php'; ?>

        <main>

        <div class="container-product">
            <h1><?= $product['name'] ?></h1>
            <img src="images/<?= $product['image'] ?>" >
            <p><?= $product['description'] ?></p>
            <p>Цена: <?= $product['price'] ?> руб.</p>
            <p>Количество на складе: <?= $product['quantity'] ?></p>

            <!-- Форма для добавления товара в корзину -->
            <form method="POST" action="add_to_cart.php">
                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                <label for="quantity">Количество:</label>
                <input type="number" id="quantity" name="quantity" min="1" max="<?= $product['quantity'] ?>" value="1">
                <button type="submit">Добавить в корзину</button>
            </form>
<!-- Форма для добавления отзыва -->
<?php if (isset($_SESSION['user_id'])): ?>
                <h2>Оставить отзыв</h2>
                <form method="POST" action="add_review.php">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    <textarea name="review" rows="5" required></textarea>
                    <button type="submit">Отправить отзыв</button>
                </form>
            <?php else: ?>
                <p>Чтобы оставить отзыв, <a href="login.php">войдите</a> или <a href="register.php">зарегистрируйтесь</a>.</p>
            <?php endif; ?>

            <!-- Отображение отзывов -->
            <h2>Отзывы</h2>
            <?php if (empty($reviews)): ?>
                <p>Отзывов пока нет.</p>
            <?php else: ?>
                <div class="reviews">
                    <?php foreach ($reviews as $review): ?>
                        <div class="review">
                            <p><strong><?= htmlspecialchars($review['username']) ?></strong> (<?= date('d.m.Y H:i', strtotime($review['created_at'])) ?>):</p>
                            <p><?= htmlspecialchars($review['review']) ?></p>
                            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                                <a href="admin/delete_review.php?id=<?= $review['id'] ?>&product_id=<?= $product['id'] ?>" onclick="return confirm('Вы уверены?')">Удалить отзыв</a>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>
    

    <?php include 'frontend/footer.php'; ?>
</body>
</html>
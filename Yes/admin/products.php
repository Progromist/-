<?php
require '../frontend/admin-auth.php';
require '../base/db.php';

// Удаление товара
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$delete_id]);
    header('Location: products.php');
    exit;
}

// Получение списка товаров
$stmt = $pdo->query("SELECT * FROM products");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление товарами</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <?php include '../frontend/header.php'; ?>

    <main>
        <div class="container">
            <h1>Управление товарами</h1>
            <a href="add_product.php" class="btn">Добавить товар</a>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Название</th>
                        <th>Описание</th>
                        <th>Цена</th>
                        <th>Количество</th>
                        <th>Изображение</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?= $product['id'] ?></td>
                            <td><?= htmlspecialchars($product['name']) ?></td>
                            <td><?= htmlspecialchars($product['description']) ?></td>
                            <td><?= $product['price'] ?> руб.</td>
                            <td><?= $product['quantity'] ?></td>
                            <td><img src="../images/<?= $product['image'] ?>" alt="<?= $product['name'] ?>" width="50"></td>
                            <td>
                                <a href="edit_product.php?id=<?= $product['id'] ?>">Редактировать</a>
                                <a href="products.php?delete_id=<?= $product['id'] ?>" onclick="return confirm('Вы уверены?')">Удалить</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>

    <?php include '../frontend/footer.php'; ?>
</body>
</html>
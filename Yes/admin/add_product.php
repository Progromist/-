<?php
require '../frontend/admin-auth.php';
require '../base/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $image = $_FILES['image']['name'];

    // Загрузка изображения
    $target_dir = "../images/";
    $target_file = $target_dir . basename($_FILES['image']['name']);
    move_uploaded_file($_FILES['image']['tmp_name'], $target_file);

    // Добавление товара
    $stmt = $pdo->prepare("INSERT INTO products (name, description, price, quantity, image) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$name, $description, $price, $quantity, $image]);

    header('Location: products.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добавить товар</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <?php include '../frontend/header.php'; ?>

    <main>
        <div class="container">
            <h1>Добавить товар</h1>
            <form method="POST" enctype="multipart/form-data">
                <label for="name">Название:</label>
                <input type="text" id="name" name="name" required>
                <label for="description">Описание:</label>
                <textarea id="description" name="description" required></textarea>
                <label for="price">Цена:</label>
                <input type="number" id="price" name="price" step="0.01" required>
                <label for="quantity">Количество:</label>
                <input type="number" id="quantity" name="quantity" required>
                <label for="image">Изображение:</label>
                <input type="file" id="image" name="image" required>
                <button type="submit">Добавить</button>
            </form>
        </div>
    </main>

    <?php include '../frontend/footer.php'; ?>
</body>
</html>
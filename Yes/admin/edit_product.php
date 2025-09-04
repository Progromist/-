<?php
require '../frontend/admin-auth.php';
require '../base/db.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    die("Товар не найден.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $image = $_FILES['image']['name'] ? $_FILES['image']['name'] : $product['image'];

    // Загрузка изображения, если оно было изменено
    if ($_FILES['image']['name']) {
        $target_dir = "../images/";
        $target_file = $target_dir . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $target_file);
    }

    // Обновление данных товара
    $stmt = $pdo->prepare("UPDATE products SET name = ?, description = ?, price = ?, quantity = ?, image = ? WHERE id = ?");
    $stmt->execute([$name, $description, $price, $quantity, $image, $id]);

    header('Location: products.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактировать товар</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <?php include '../frontend/header.php'; ?>

    <main>
        <div class="container">
            <h1>Редактировать товар</h1>
            <form method="POST" enctype="multipart/form-data">
                <label for="name">Название:</label>
                <input type="text" id="name" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
                <label for="description">Описание:</label>
                <textarea id="description" name="description" required><?= htmlspecialchars($product['description']) ?></textarea>
                <label for="price">Цена:</label>
                <input type="number" id="price" name="price" step="0.01" value="<?= $product['price'] ?>" required>
                <label for="quantity">Количество:</label>
                <input type="number" id="quantity" name="quantity" value="<?= $product['quantity'] ?>" required>
                <label for="image">Изображение:</label>
                <input type="file" id="image" name="image">
                <img src="../images/<?= $product['image'] ?>" alt="<?= $product['name'] ?>" width="100">
                <button type="submit">Сохранить</button>
            </form>
        </div>
    </main>

    <?php include '../frontend/footer.php'; ?>
</body>
</html>
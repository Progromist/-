<?php
require '../frontend/admin-auth.php';
require '../base/db.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$id]);
$order = $stmt->fetch();

if (!$order) {
    die("Заказ не найден.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'];

    // Обновление статуса заказа
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$status, $id]);

    header('Location: orders.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактировать заказ</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <?php include '../frontend/header.php'; ?>

    <main>
        <div class="container">
            <h1>Редактировать заказ</h1>
            <form method="POST">
                <label for="status">Статус:</label>
                <select id="status" name="status" required>
                    <option value="pending" <?= $order['status'] === 'pending' ? 'selected' : '' ?>>В обработке</option>
                    <option value="completed" <?= $order['status'] === 'completed' ? 'selected' : '' ?>>Завершен</option>
                </select>
                <button type="submit">Сохранить</button>
            </form>
        </div>
    </main>

    <?php include '../frontend/footer.php'; ?>
</body>
</html>
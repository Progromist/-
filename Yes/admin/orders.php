<?php
require '../frontend/admin-auth.php';
require '../base/db.php';

// Получение списка заказов
$stmt = $pdo->query("
    SELECT orders.*, users.username 
    FROM orders 
    JOIN users ON orders.user_id = users.id 
    ORDER BY created_at DESC
");
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление заказами</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <?php include '../frontend/header.php'; ?>

    <main>
        <div class="container">
            <h1>Управление заказами</h1>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Пользователь</th>
                        <th>Общая сумма</th>
                        <th>Дата доставки</th>
                        <th>Статус</th>
                        <th>Дата заказа</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><?= $order['id'] ?></td>
                            <td><?= htmlspecialchars($order['username']) ?></td>
                            <td><?= $order['total_amount'] ?> руб.</td>
                            <td><?= date('d.m.Y', strtotime($order['delivery_date'])) ?></td>
                            <td><?= $order['status'] === 'pending' ? 'В обработке' : 'Завершен' ?></td>
                            <td><?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></td>
                            <td>
                                <a href="edit_order.php?id=<?= $order['id'] ?>">Редактировать</a>
                                <a href="delete_order.php?id=<?= $order['id'] ?>" onclick="return confirm('Вы уверены?')">Удалить</a>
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
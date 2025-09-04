<?php
session_start();
require 'base/db.php';
require 'auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'];
    $review = $_POST['review'];

    // Проверка, существует ли товар
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();

    if (!$product) {
        die("Товар не найден.");
    }

    // Добавление отзыва
    $stmt = $pdo->prepare("INSERT INTO reviews (user_id, product_id, review) VALUES (?, ?, ?)");
    $stmt->execute([$_SESSION['user_id'], $product_id, $review]);

    header("Location: product.php?id=$product_id");
    exit;
}
?>
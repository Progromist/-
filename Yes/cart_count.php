<?php
session_start();
require 'base/db.php';

// По умолчанию количество товаров в корзине равно 0
$cart_count = 0;

// Если пользователь авторизован, получаем количество товаров в корзине
if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT SUM(quantity) as total FROM cart WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $result = $stmt->fetch();
    $cart_count = $result['total'] ?? 0;
}

// Возвращаем количество товаров в корзине
echo $cart_count;
?>
<?php
session_start();
require 'base/db.php';
require 'auth.php';

if (isset($_GET['id'])) {
    $cart_id = $_GET['id'];

    // Проверка, существует ли запись в корзине
    $stmt = $pdo->prepare("SELECT * FROM cart WHERE id = ? AND user_id = ?");
    $stmt->execute([$cart_id, $_SESSION['user_id']]);
    $cart_item = $stmt->fetch();

    if ($cart_item) {
        // Удаление товара из корзины
        $stmt = $pdo->prepare("DELETE FROM cart WHERE id = ?");
        $stmt->execute([$cart_id]);
    }
}

header('Location: cart.php');
exit;
?>
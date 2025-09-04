<?php
session_start();
require '../frontend/admin-auth.php';
require '../base/db.php';

if (isset($_GET['id']) && isset($_GET['product_id'])) {
    $review_id = $_GET['id'];
    $product_id = $_GET['product_id'];

    // Удаление отзыва
    $stmt = $pdo->prepare("DELETE FROM reviews WHERE id = ?");
    $stmt->execute([$review_id]);

    header("Location: ../product.php?id=$product_id");
    exit;
}
?>
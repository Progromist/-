<?php
require '../frontend/admin-auth.php';
require '../base/db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("DELETE FROM orders WHERE id = ?");
    $stmt->execute([$id]);
}

header('Location: orders.php');
exit;
?>
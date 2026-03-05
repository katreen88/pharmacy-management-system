<?php
session_start();
require 'includes/db_connection.php';

if(isset($_GET['id'])) {
    $product_id = (int)$_GET['id'];

    if(isset($_SESSION['user_id'])) {
        // المستخدم مسجل، حذف من قاعدة البيانات
        $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$_SESSION['user_id'], $product_id]);
    } else {
        // المستخدم غير مسجل، حذف من Session
        if(isset($_SESSION['cart'][$product_id])) {
            unset($_SESSION['cart'][$product_id]);
        }
    }
}

header("Location: cart.php");
exit;

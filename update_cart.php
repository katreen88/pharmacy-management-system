
<?php
session_start();
require 'includes/db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = (int)$_POST['product_id'];
    $quantity   = (int)$_POST['quantity'];

    if ($quantity < 1) $quantity = 1;

    if (isset($_SESSION['user_id'])) {
        // المستخدم مسجل، حدّث الكمية في قاعدة البيانات
        $user_id = $_SESSION['user_id'];
        $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$quantity, $user_id, $product_id]);
    } else {
        // المستخدم غير مسجل، حدّث الكمية في Session
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]['quantity'] = $quantity;
        }
    }
}

// إعادة التوجيه للصفحة السابقة
header("Location: cart.php");
exit;

<?php
session_start();
require 'includes/db_connection.php';

// تحقق أن المستخدم مسجل دخول
if(!isset($_SESSION['user_id'])) {
    // إذا لم يكن مسجل دخول، يمكن استخدام الكارت بالـ Session فقط
    $guest_cart = true;
    if(!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
} else {
    $guest_cart = false;
    $user_id = $_SESSION['user_id'];
}

if(isset($_POST['product_id'])) {
    $product_id = (int)$_POST['product_id'];

    // جلب بيانات المنتج
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();

    if($product) {
        if($guest_cart) {
            // Cart للمستخدم غير المسجل (Session)
            if(isset($_SESSION['cart'][$product_id])) {
                $_SESSION['cart'][$product_id]['quantity'] += 1;
            } else {
                $_SESSION['cart'][$product_id] = [
                    'name' => $product['name'],
                    'price' => $product['price'],
                    'image' => $product['image'],
                    'quantity' => 1
                ];
            }
        } else {
            // Cart للمستخدم المسجل (قاعدة البيانات)
            $stmt = $pdo->prepare("SELECT * FROM cart WHERE user_id = ? AND product_id = ?");
            $stmt->execute([$user_id, $product_id]);
            $cart_item = $stmt->fetch();

            if($cart_item) {
                $stmt = $pdo->prepare("UPDATE cart SET quantity = quantity + 1 WHERE user_id = ? AND product_id = ?");
                $stmt->execute([$user_id, $product_id]);
            } else {
                $stmt = $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, 1)");
                $stmt->execute([$user_id, $product_id]);
            }
        }
    }
}

// إعادة التوجيه للصفحة السابقة
header("Location: " . $_SERVER['HTTP_REFERER']);
exit;
?>

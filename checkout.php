
<?php
session_start();
require 'includes/db_connection.php';

$cart = [];

// إذا المستخدم مسجل، جلب Cart من قاعدة البيانات
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $stmt = $pdo->prepare("SELECT c.product_id, c.quantity, p.name, p.price, p.image
                           FROM cart c
                           JOIN products p ON c.product_id = p.id
                           WHERE c.user_id = ?");
    $stmt->execute([$user_id]);
    $cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // إعادة ترتيب Cart لتكون بنفس صيغة Session
    foreach ($cart_items as $item) {
        $cart[$item['product_id']] = [
            'name' => $item['name'],
            'price' => $item['price'],
            'image' => $item['image'],
            'quantity' => $item['quantity']
        ];
    }
} else {
    $cart = $_SESSION['cart'] ?? [];
}

// معالجة POST لتحديث الكميات أو مسح Cart
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update'])) {
        foreach ($_POST['quantities'] as $product_id => $qty) {
            $product_id = (int)$product_id;
            $qty = (int)$qty;
            if ($qty <= 0) {
                unset($cart[$product_id]);
                if (isset($_SESSION['user_id'])) {
                    $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ?");
                    $stmt->execute([$_SESSION['user_id'], $product_id]);
                }
            } else {
                $cart[$product_id]['quantity'] = $qty;
                if (isset($_SESSION['user_id'])) {
                    $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?");
                    $stmt->execute([$qty, $_SESSION['user_id'], $product_id]);
                }
            }
        }
    } elseif (isset($_POST['clear'])) {
        $cart = [];
        if (isset($_SESSION['user_id'])) {
            $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
            $stmt->execute([$_SESSION['user_id']]);
        }
    }

    // تحديث Session
    $_SESSION['cart'] = $cart;
    header("Location: checkout.php");
    exit;
}

// حساب الإجمالي
$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PharmaCare - Checkout</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>

<?php include 'includes/header.php'; ?>

<div class="container py-5">
    <h2 class="text-center mb-4">Checkout</h2>

    <?php if(empty($cart)): ?>
        <p class="text-center text-muted">Your cart is empty. <a href="products.php">Shop now</a></p>
    <?php else: ?>
        <form method="POST">
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($cart as $id => $item): ?>
                        <tr>
                            <td>
                                <img src="assets/images/<?= htmlspecialchars($item['image']) ?>" width="50" class="me-2">
                                <?= htmlspecialchars($item['name']) ?>
                            </td>
                            <td>$<?= number_format($item['price'], 2) ?></td>
                            <td>
                                <input type="number" name="quantities[<?= $id ?>]" value="<?= $item['quantity'] ?>" min="0" class="form-control" style="width:80px;">
                            </td>
                            <td>$<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4>Total: $<?= number_format($total, 2) ?></h4>
                <div>
                    <button type="submit" name="update" class="btn btn-primary me-2">Update Cart</button>
                    <button type="submit" name="clear" class="btn btn-danger">Clear Cart</button>
                </div>
            </div>

            <a href="payment.php" class="btn btn-success w-100">Proceed to Payment</a>
        </form>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>

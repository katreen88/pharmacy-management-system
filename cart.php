<?php
session_start();
require 'includes/db_connection.php';

$total = 0;
$cart_items = [];

// إذا المستخدم مسجل، جلب Cart من قاعدة البيانات
if(isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $stmt = $pdo->prepare("SELECT c.product_id, c.quantity, p.name, p.price, p.image 
                           FROM cart c 
                           JOIN products p ON c.product_id = p.id 
                           WHERE c.user_id = ?");
    $stmt->execute([$user_id]);
    $cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    // المستخدم غير مسجل، استخدم Session
    $cart_items = $_SESSION['cart'] ?? [];
}
?>

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Shopping Cart</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>

<?php include 'includes/header.php'; ?>

<div class="container py-5">
    <h2 class="mb-4 text-center">Your Cart</h2>

    <?php if(!empty($cart_items)): ?>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($cart_items as $id => $item): 
                    $qty = $item['quantity'];
                    $subtotal = $item['price'] * $qty;
                    $total += $subtotal;
                ?>
                <tr>
                    <td>
                        <img src="assets/images/<?= htmlspecialchars($item['image']) ?>" width="50" class="me-2">
                        <?= htmlspecialchars($item['name']) ?>
                    </td>
                    <td>$<?= number_format($item['price'],2) ?></td>
                    <td>
                        <form method="POST" action="update_cart.php" class="d-flex align-items-center">
                            <input type="hidden" name="product_id" value="<?= $item['product_id'] ?? $id ?>">
                            <input type="number" name="quantity" value="<?= $qty ?>" min="1" class="form-control form-control-sm me-2" style="width:70px;">
                            <button type="submit" class="btn btn-sm btn-primary">Update</button>
                        </form>
                    </td>
                    <td>$<?= number_format($subtotal,2) ?></td>
                    <td>
                        <a href="remove_from_cart.php?id=<?= $item['product_id'] ?? $id ?>" class="btn btn-danger btn-sm">Remove</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <h4 class="text-end">Total: $<?= number_format($total,2) ?></h4>
        <a href="checkout.php" class="btn btn-success float-end">Checkout</a>
    <?php else: ?>
        <p class="text-center text-muted">Your cart is empty.</p>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>

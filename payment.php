
<?php
session_start();

// التأكد من وجود Cart
$cart = $_SESSION['cart'] ?? [];

// حساب الإجمالي
$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['quantity'];
}

// معالجة الدفع عند إرسال الفورم
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $card_name   = trim($_POST['card_name']);
    $card_number = trim($_POST['card_number']);
    $expiry      = trim($_POST['expiry']);
    $cvv         = trim($_POST['cvv']);

    // تحقق مبدئي من صحة البيانات
    if (empty($card_name) || empty($card_number) || empty($expiry) || empty($cvv)) {
        $message = "Please fill in all payment fields.";
    } elseif (!preg_match('/^\d{16}$/', $card_number)) {
        $message = "Card number must be 16 digits.";
    } elseif (!preg_match('/^\d{3,4}$/', $cvv)) {
        $message = "CVV must be 3 or 4 digits.";
    } else {
        // هنا يمكن إضافة تكامل مع بوابة دفع حقيقية
        // سنعتبر الدفع ناجح للتجربة
        $_SESSION['cart'] = []; // مسح الكارت بعد الدفع
        $message = "✅ Payment successful! Thank you for your purchase.";
    }
}
?>

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PharmaCare - Payment</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>

<?php include 'includes/header.php'; ?>

<div class="container py-5">
    <h2 class="text-center mb-4">Payment</h2>

    <?php if($message): ?>
        <div class="alert <?= strpos($message,'successful') !== false ? 'alert-success' : 'alert-danger' ?> text-center">
            <?= $message ?>
        </div>
        <?php if(strpos($message,'successful') !== false): ?>
            <p class="text-center"><a href="index.php" class="btn btn-primary mt-3">Back to Home</a></p>
        <?php endif; ?>
    <?php endif; ?>

    <?php if(!empty($cart) && strpos($message,'successful') === false): ?>
        <h4 class="mb-3">Total Amount: $<?= number_format($total, 2) ?></h4>

        <form method="POST" class="mx-auto" style="max-width: 500px;">
            <div class="mb-3">
                <label>Cardholder Name</label>
                <input type="text" name="card_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Card Number</label>
                <input type="text" name="card_number" class="form-control" maxlength="16" required>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label>Expiry Date (MM/YY)</label>
                    <input type="text" name="expiry" class="form-control" placeholder="MM/YY" required>
                </div>
                <div class="col-md-6">
                    <label>CVV</label>
                    <input type="text" name="cvv" class="form-control" maxlength="4" required>
                </div>
            </div>
            <button type="submit" class="btn btn-success w-100">Pay $<?= number_format($total, 2) ?></button>
        </form>
    <?php elseif(empty($cart) && strpos($message,'successful') === false): ?>
        <p class="text-center text-muted">Your cart is empty. <a href="products.php">Shop now</a></p>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>

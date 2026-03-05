
<?php
session_start();
require 'includes/db_connection.php';

$message = '';

if (isset($_POST['login'])) {
    $email = trim($_POST['email']); // البريد الإلكتروني
    $password = $_POST['password'];

    // البحث عن المستخدم بواسطة البريد الإلكتروني
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // حفظ معلومات الجلسة
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username']; // لا زلنا نحتفظ بالاسم للعرض
        $_SESSION['email'] = $user['email'];
        $_SESSION['accessLevel'] = $user['accessLevel'];

        // إعادة توجيه حسب صلاحية المستخدم
        if ($user['accessLevel'] == 1) { // أدمن
            header("Location: admin/dashboard.php");
        } else { // مستخدم عادي
            header("Location: index.php");
        }
        exit;
    } else {
        $message = "Invalid email or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - PharmaCare</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include 'includes/header.php'; ?>
<main>
<div class="container py-5">
    <h2 class="text-center mb-4">Login</h2>

    <?php if($message) echo "<div class='alert alert-danger text-center'>$message</div>"; ?>

    <form method="POST" class="mx-auto" style="max-width: 400px;">
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
    </form>

    <div class="text-center mt-3">
        <a href="forgot_password.php">Forgot Password?</a>
    </div>

    <p class="text-center mt-3">
        Don't have an account? <a href="register.php">Sign Up here</a>
    </p>
</div>
</main>

<?php include 'includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

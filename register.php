
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PharmaCare - Sign Up</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>

<?php
session_start(); // بدء الجلسة

require 'includes/db_connection.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    // التحقق من Username
    if (!preg_match('/^[a-zA-Z0-9]{4,}$/', $username)) {
        $message = "Username must be at least 4 characters and contain only letters and numbers.";
    }
    // التحقق من Email
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email address.";
    }
    // التحقق من Password
    elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/', $password)) {
        $message = "Password must be at least 8 characters, include uppercase, lowercase, number, and special character.";
    }
    else {
        // التحقق من وجود Username أو Email مسبقًا
        $checkStmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $checkStmt->execute([$username, $email]);

        if ($checkStmt->rowCount() > 0) {
            $message = "Username or Email already exists!";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            if ($stmt->execute([$username, $email, $hashedPassword])) {
                // تسجيل اسم المستخدم في الجلسة مباشرة بعد التسجيل
                $_SESSION['username'] = $username;
                header("Location: index.php"); // إعادة التوجيه للصفحة الرئيسية
                exit;
            } else {
                $message = "Error: Could not register user.";
            }
        }
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="container py-5">
    <h2 class="text-center mb-4">Sign Up</h2>
    <?php if($message) echo "<div class='alert alert-info text-center'>$message</div>"; ?>
    <form id="registerForm" action="register.php" method="POST" class="mx-auto" style="max-width: 400px;">
        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
            <small class="text-danger" id="usernameError"></small>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
            <small class="text-danger" id="emailError"></small>
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
            <small class="text-muted">At least 8 characters, include uppercase, lowercase, number, and special character.</small>
            <small class="text-danger" id="passwordError"></small>
        </div>
        <button type="submit" class="btn btn-primary w-100">Sign Up</button>
    </form>
    <p class="text-center mt-3">Already have an account? <a href="login.php">Login here</a></p>
</div>

<script>
document.getElementById('registerForm').addEventListener('submit', function(e) {
    let valid = true;

    // Reset errors
    document.getElementById('usernameError').innerText = '';
    document.getElementById('emailError').innerText = '';
    document.getElementById('passwordError').innerText = '';

    // Username validation
    const username = this.username.value.trim();
    if(!/^[a-zA-Z0-9]{4,}$/.test(username)) {
        document.getElementById('usernameError').innerText = 'Username must be at least 4 characters and contain only letters and numbers.';
        valid = false;
    }

    // Email validation
    const email = this.email.value.trim();
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if(!emailPattern.test(email)) {
        document.getElementById('emailError').innerText = 'Please enter a valid email.';
        valid = false;
    }

    // Password validation
    const password = this.password.value;
    const passwordPattern = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;
    if(!passwordPattern.test(password)) {
        document.getElementById('passwordError').innerText = 'Password must be at least 8 characters, include uppercase, lowercase, number, and special character.';
        valid = false;
    }

    if(!valid) e.preventDefault();
});
</script>

<?php include 'includes/footer.php'; ?>

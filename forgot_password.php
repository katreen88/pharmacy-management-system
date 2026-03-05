<?php
session_start();
require 'includes/db_connection.php';
require 'vendor/autoload.php'; // Composer autoload for PHPMailer

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    if ($email === '') {
        $message = 'Please enter your email.';
    } else {
        // تحقق من وجود المستخدم
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user) {
            // توليد توكن وعمره ساعة
            $token = bin2hex(random_bytes(24));
            $expiry = date('Y-m-d H:i:s', strtotime('+1 hour')); // استخدام token_expiry

            $stmt = $pdo->prepare("UPDATE users SET reset_token=?, token_expiry=? WHERE id=?");
            $stmt->execute([$token, $expiry, $user['id']]);

            // إعداد PHPMailer مع Gmail
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'krkrjason78@gmail.com';  // ضع بريد Gmail هنا
                $mail->Password = 'oitsdcuymqkbgwsh';      // ضع App Password هنا
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;

                $mail->setFrom('krkrjason78@gmail.com', 'PharmaCare');
                $mail->addAddress($user['email'], $user['username']);

                $mail->isHTML(true);
                $mail->Subject = 'Reset Your Password';
                $mail->Body = "
                    Hi {$user['username']},<br><br>
                    Click this link to reset your password:<br>
                    <a href='http://localhost/2.pharmacy-website/reset_password.php?token={$token}'>Reset Password</a><br><br>
                    This link is valid for 1 hour.
                ";

                $mail->send();
                $message = "A reset link has been sent to your email! Check your inbox.";
            } catch (Exception $e) {
                $message = 'Mailer Error: ' . $mail->ErrorInfo;
            }
        } else {
            $message = 'No account found with that email.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Forgot Password - PharmaCare</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'includes/header.php'; ?>

<div class="container py-5" style="max-width: 500px;">
    <h2 class="text-center mb-4">Forgot Password</h2>

    <?php if($message): ?>
        <div class="alert alert-info text-center"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Send Reset Link</button>
    </form>

    <div class="text-center mt-3">
        <a href="login.php">Back to Login</a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

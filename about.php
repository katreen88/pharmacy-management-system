<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
?>

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PharmaCare - About Us</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="assets/css/footer.css">
</head>

<?php include 'includes/header.php'; ?>

<main class="flex-grow-1">
    <div class="container py-5">
        <h2>About Us</h2>
        <p>
            PharmaCare is a trusted online pharmacy providing quality medicines, supplements, and personal care products. 
            Our goal is to improve the health and well-being of our customers.
        </p>
    </div>
</main>

<?php include 'includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

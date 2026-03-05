<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

require 'includes/db_connection.php';

// مصفوفة الصور لكل منتج حسب الـ id
$productsImages = [
    1 => ['panadol.png', 'panadol2.png', 'panadol3.png'], // كارد 1
    2 => ['vitamin_c.png','vitamin_c2.png', 'vitamin_c3.png'], // كارد 2
    3 => ['sanitizer1.png','sanitizer2.png','sanitizer3.png'], // كارد 3
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PharmaCare - Home</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/home.css">
<style>
/* الصورة تظهر بالكامل داخل Carousel */
.carousel-item img {
    width: 100%;
    height: auto;
    object-fit: contain; /* تظهر الصورة كاملة */
    max-height: 300px; /* يمكن تعديلها حسب الرغبة */
}

/* النقاط أسفل الصورة */
.carousel-indicators {
    position: relative;
    bottom: 0;
    margin-top: 10px;
    display: flex;
    justify-content: center;
}

.carousel-indicators button {
    background-color: rgba(0,0,0,0.5);
    width: 12px;
    height: 12px;
    border-radius: 50%;
    margin: 0 4px;
}

.carousel-indicators .active {
    background-color: #007bff;
}
</style>
</head>
<body>

<?php include 'includes/header.php'; ?>

<header class="hero text-dark text-center py-5">
    <div class="container">
        <h1>
            <?php 
            if(isset($_SESSION['username']) && !empty($_SESSION['username'])) {
                echo "Welcome, " . htmlspecialchars($_SESSION['username']) . "!";
            } else {
                echo "Welcome to PharmaCare";
            }
            ?>
        </h1>
        <p>Your trusted online pharmacy for medicine, supplements, and personal care products.</p>

        <form class="row g-2 justify-content-center mt-4" method="GET" action="products.php">
            <div class="col-md-6 col-sm-8">
                <input type="text" class="form-control form-control-lg" name="search" placeholder="Search products...">
            </div>
            <div class="col-md-2 col-sm-4">
                <button type="submit" class="btn btn-primary btn-lg w-100">Search</button>
            </div>
        </form>
        <a href="products.php" class="btn btn-primary btn-lg mt-3">Shop Now</a>
    </div>
</header>

<section class="featured py-5">
    <div class="container">
        <h2 class="text-center mb-4">Featured Products</h2>
        <div class="row">
            <?php
            $stmt = $pdo->query("SELECT * FROM products ORDER BY id ASC");
            $featuredProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach($featuredProducts as $product):
                $images = $productsImages[$product['id']] ?? [$product['image']];
            ?>
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <!-- Carousel داخل الكارد -->
                    <div id="carousel<?= $product['id'] ?>" class="carousel slide" data-bs-interval="false">

                        <!-- Carousel items -->
                        <div class="carousel-inner">
                            <?php foreach($images as $index => $img):
                                $active = $index === 0 ? 'active' : '';
                                $imgPath = 'assets/images/' . $img;
                                if(!file_exists($imgPath)) $imgPath = 'assets/images/default.jpg';
                            ?>
                                <div class="carousel-item <?= $active ?>">
                                    <img src="<?= htmlspecialchars($imgPath) ?>" class="d-block w-100 img-fluid" alt="<?= htmlspecialchars($product['name']) ?>">
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Indicators: أسفل الصورة -->
                        <div class="carousel-indicators mt-2">
                            <?php foreach($images as $i => $img): ?>
                                <button type="button" data-bs-target="#carousel<?= $product['id'] ?>" data-bs-slide-to="<?= $i ?>" class="<?= $i===0?'active':'' ?>" aria-current="<?= $i===0?'true':'' ?>" aria-label="Slide <?= $i+1 ?>"></button>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($product['name']) ?></h5>
                        <p class="card-text"><?= htmlspecialchars($product['description']) ?></p>
                        <p class="fw-bold">$<?= htmlspecialchars($product['price']) ?></p>

                        <?php if(isset($_SESSION['username']) && !empty($_SESSION['username'])): ?>
                            <form method="POST" action="add_to_cart.php">
                                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                <button type="submit" class="btn btn-primary w-100">Add to Cart</button>
                            </form>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-warning w-100">Login to Add to Cart</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="promotions bg-primary text-white py-5">
    <div class="container text-center">
        <h2>Current Promotions</h2>
        <p>Get 20% off on all supplements this week!</p>
        <a href="products.php" class="btn btn-light">Shop Now</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>


<?php include('includes/header.php'); ?>

<?php
$featured_products = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC LIMIT 8");
$category_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM categories"))['total'] ?? 0;
$product_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM products"))['total'] ?? 0;
?>

<style>
    .hero-section {
        background: linear-gradient(135deg, rgba(37,99,235,0.92), rgba(16,185,129,0.88)),
                    url('https://images.unsplash.com/photo-1517849845537-4d257902454a?auto=format&fit=crop&w=1400&q=80') center/cover;
        color: white;
        padding: 90px 0;
        border-radius: 24px;
        margin-top: 25px;
    }

    .hero-section h1 {
        font-size: 52px;
        font-weight: 800;
        line-height: 1.2;
    }

    .hero-section p {
        font-size: 18px;
        max-width: 650px;
        margin: 18px auto 30px;
    }

    .hero-btns a {
        margin: 8px;
        padding: 12px 28px;
        border-radius: 12px;
        font-weight: 600;
    }

    .stats-box {
        background: #fff;
        border-radius: 18px;
        padding: 25px;
        box-shadow: 0 8px 22px rgba(0,0,0,0.06);
        text-align: center;
        height: 100%;
    }

    .stats-box h3 {
        font-size: 32px;
        font-weight: 800;
        margin-bottom: 8px;
        color: #2563eb;
    }

    .section-title {
        font-size: 32px;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .section-subtitle {
        color: #6b7280;
        margin-bottom: 30px;
    }

    .feature-card {
        background: #fff;
        border-radius: 18px;
        padding: 25px;
        box-shadow: 0 8px 22px rgba(0,0,0,0.06);
        text-align: center;
        height: 100%;
        transition: 0.3s;
    }

    .feature-card:hover {
        transform: translateY(-5px);
    }

    .feature-icon {
        font-size: 34px;
        margin-bottom: 12px;
    }

    .product-card {
        border: none;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 8px 22px rgba(0,0,0,0.06);
        transition: 0.3s;
        height: 100%;
    }

    .product-card:hover {
        transform: translateY(-6px);
    }

    .product-card img {
        height: 230px;
        object-fit: cover;
        width: 100%;
    }

    .product-card .card-body {
        padding: 18px;
    }

    .product-card .card-title {
        font-size: 18px;
        font-weight: 700;
    }

    .price-tag {
        color: #16a34a;
        font-size: 20px;
        font-weight: 800;
    }

    .cta-banner {
        background: linear-gradient(135deg, #111827, #1f2937);
        color: white;
        border-radius: 24px;
        padding: 50px 30px;
    }
</style>

<div class="container py-4">

    <!-- Hero Section -->
    <div class="hero-section text-center shadow">
        <div class="container">
            <h1>Everything Your Pet Needs, All in One Place</h1>
            <p>
                Shop premium food, toys, grooming essentials, and accessories for dogs, cats, and more.
                Keep your furry friends happy, healthy, and spoiled a little.
            </p>
            <div class="hero-btns">
                <a href="shop.php" class="btn btn-light btn-lg">Shop Now</a>
                <a href="contact.php" class="btn btn-outline-light btn-lg">Contact Us</a>
            </div>
        </div>
    </div>

    <!-- Stats -->
    <div class="row g-4 my-5">
        <div class="col-md-4">
            <div class="stats-box">
                <h3><?php echo $product_count; ?>+</h3>
                <p class="mb-0">Quality Products</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-box">
                <h3><?php echo $category_count; ?>+</h3>
                <p class="mb-0">Product Categories</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-box">
                <h3>100%</h3>
                <p class="mb-0">Pet Love Guaranteed</p>
            </div>
        </div>
    </div>

    <!-- Features -->
    <div class="text-center mb-4">
        <h2 class="section-title">Why Choose Our Pet Shop?</h2>
        <p class="section-subtitle">A better shopping experience for pet parents and their adorable troublemakers.</p>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="feature-card">
                <div class="feature-icon">🐶</div>
                <h5>Premium Pet Products</h5>
                <p class="text-muted mb-0">Carefully selected food, accessories, toys, and grooming products for every pet.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-card">
                <div class="feature-icon">🚚</div>
                <h5>Fast Order Processing</h5>
                <p class="text-muted mb-0">Smooth checkout flow and quick order handling so your pet gets what it needs sooner.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-card">
                <div class="feature-icon">💙</div>
                <h5>Trusted by Pet Lovers</h5>
                <p class="text-muted mb-0">Built for pet owners who want convenience, quality, and a store they can rely on.</p>
            </div>
        </div>
    </div>

    <!-- Latest Products -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="section-title mb-1">Latest Products</h2>
            <p class="section-subtitle mb-0">Fresh picks for your furry companions.</p>
        </div>
        <a href="shop.php" class="btn btn-primary">View All Products</a>
    </div>

    <div class="row g-4">
        <?php if ($featured_products && mysqli_num_rows($featured_products) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($featured_products)): ?>
                <div class="col-md-3 col-sm-6">
                    <div class="card product-card">
                        <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>"
                             alt="<?php echo htmlspecialchars($row['product_name']); ?>"
                             onerror="this.src='https://via.placeholder.com/400x300?text=No+Image';">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($row['product_name']); ?></h5>
                            <p class="text-muted small mb-2">
                                Best quality product for your pet.                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="price-tag">₹<?php echo $row['price']; ?></span>
                            </div>
                            <div class="mt-3 d-flex gap-2">
                                <a href="product.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-primary btn-sm w-50">View</a>
                                <a href="cart.php?add=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm w-50">Add</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info text-center">No products available right now.</div>
            </div>
        <?php endif; ?>
    </div>

    <!-- CTA Banner -->
    <div class="cta-banner text-center mt-5 shadow">
        <h2 class="fw-bold mb-3">Give Your Pet the Best</h2>
        <p class="mb-4">Browse our collection and find the perfect essentials, treats, and toys today.</p>
        <a href="shop.php" class="btn btn-success btn-lg px-4">Start Shopping</a>
    </div>

</div>

<?php include('includes/footer.php'); ?>
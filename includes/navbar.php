<?php
$cart_count = 0;
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $qty) {
        $cart_count += $qty;
    }
}

$current_page = basename($_SERVER['PHP_SELF']);
?>

<nav class="navbar navbar-expand-lg main-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand" href="/pet_shop/index.php">
            Pet<span>Shop</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?php if($current_page=='index.php') echo 'active'; ?>" href="/pet_shop/index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php if($current_page=='shop.php') echo 'active'; ?>" href="/pet_shop/shop.php">Shop</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php if($current_page=='contact.php') echo 'active'; ?>" href="/pet_shop/contact.php">Contact</a>
                </li>

                <?php if (isLoggedIn()): ?>
                    <li class="nav-item">
                        <a class="nav-link <?php if($current_page=='my_orders.php') echo 'active'; ?>" href="/pet_shop/my_orders.php">My Orders</a>
                    </li>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/pet_shop/admin/dashboard.php">Admin Panel</a>
                        </li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>

            <div class="d-flex align-items-center gap-2">
                <a href="/pet_shop/cart.php" class="btn btn-outline-primary nav-btn">
                    <i class="fa-solid fa-cart-shopping"></i>
                    Cart
                    <?php if($cart_count > 0): ?>
                        <span class="badge-cart"><?php echo $cart_count; ?></span>
                    <?php endif; ?>
                </a>

                <?php if (isLoggedIn()): ?>
                    <a href="/pet_shop/logout.php" class="btn btn-danger nav-btn">Logout</a>
                <?php else: ?>
                    <a href="/pet_shop/login.php" class="btn btn-outline-dark nav-btn">Login</a>
                    <a href="/pet_shop/register.php" class="btn btn-primary nav-btn">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
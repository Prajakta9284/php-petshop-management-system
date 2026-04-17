<?php include('includes/header.php'); ?>

<?php
if (!isLoggedIn()) {
    redirect('login.php');
}

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (empty($_SESSION['cart'])) {
    redirect('cart.php');
}

$message = "";
$total = 0;
$order_products = [];
$stock_error = false;

/* Rebuild order data from database */
foreach ($_SESSION['cart'] as $id => $qty) {
    $id = (int)$id;
    $qty = (int)$qty;

    if ($qty <= 0) {
        unset($_SESSION['cart'][$id]);
        continue;
    }

    $res = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
    $product = mysqli_fetch_assoc($res);

    if (!$product) {
        unset($_SESSION['cart'][$id]);
        continue;
    }

    if ($qty > $product['stock']) {
        $stock_error = true;
        $message .= "<div class='alert alert-warning rounded-4 mb-2'>Stock not available for " . htmlspecialchars($product['product_name']) . ". Available stock: " . $product['stock'] . ".</div>";
        $_SESSION['cart'][$id] = $product['stock'];
        $qty = $product['stock'];
    }

    if ($qty <= 0) {
        unset($_SESSION['cart'][$id]);
        continue;
    }

    $subtotal = $product['price'] * $qty;
    $total += $subtotal;

    $order_products[] = [
        'id' => $product['id'],
        'product_name' => $product['product_name'],
        'price' => $product['price'],
        'qty' => $qty,
        'stock' => $product['stock'],
        'subtotal' => $subtotal
    ];
}

if (empty($order_products)) {
    redirect('cart.php');
}

if (isset($_POST['place_order'])) {
    $user_id = (int)$_SESSION['user_id'];
    $customer_name = mysqli_real_escape_string($conn, trim($_POST['customer_name']));
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $address = mysqli_real_escape_string($conn, trim($_POST['address']));
    $city = mysqli_real_escape_string($conn, trim($_POST['city']));
    $pincode = mysqli_real_escape_string($conn, trim($_POST['pincode']));

    if ($customer_name === "" || $phone === "" || $address === "" || $city === "" || $pincode === "") {
        $message .= "<div class='alert alert-danger rounded-4'>All fields are required.</div>";
    } else {
        $fresh_total = 0;
        $fresh_products = [];
        $can_place_order = true;

        /* Re-check stock at final order time */
        foreach ($_SESSION['cart'] as $id => $qty) {
            $id = (int)$id;
            $qty = (int)$qty;

            $res = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
            $product = mysqli_fetch_assoc($res);

            if (!$product) {
                $can_place_order = false;
                $message .= "<div class='alert alert-danger rounded-4 mb-2'>A product in your cart no longer exists.</div>";
                unset($_SESSION['cart'][$id]);
                continue;
            }

            if ($product['stock'] < $qty) {
                $can_place_order = false;
                $_SESSION['cart'][$id] = $product['stock'];
                $message .= "<div class='alert alert-warning rounded-4 mb-2'>Insufficient stock for " . htmlspecialchars($product['product_name']) . ". Cart updated to available stock.</div>";
                continue;
            }

            if ($qty <= 0) {
                $can_place_order = false;
                unset($_SESSION['cart'][$id]);
                continue;
            }

            $subtotal = $product['price'] * $qty;
            $fresh_total += $subtotal;

            $fresh_products[] = [
                'id' => $product['id'],
                'price' => $product['price'],
                'qty' => $qty,
                'stock' => $product['stock']
            ];
        }

        if (empty($_SESSION['cart'])) {
            redirect('cart.php');
        }

        if ($can_place_order && !empty($fresh_products)) {
            mysqli_begin_transaction($conn);

            try {
                $insert_order = mysqli_query($conn, "INSERT INTO orders(user_id, customer_name, phone, address, city, pincode, total_amount, status)
                                                     VALUES($user_id, '$customer_name', '$phone', '$address', '$city', '$pincode', $fresh_total, 'Pending')");

                if (!$insert_order) {
                    throw new Exception("Order insert failed");
                }

                $order_id = mysqli_insert_id($conn);

                foreach ($fresh_products as $item) {
                    $product_id = (int)$item['id'];
                    $qty = (int)$item['qty'];
                    $price = (float)$item['price'];

                    $insert_item = mysqli_query($conn, "INSERT INTO order_items(order_id, product_id, quantity, price)
                                                        VALUES($order_id, $product_id, $qty, $price)");

                    if (!$insert_item) {
                        throw new Exception("Order item insert failed");
                    }

                    $update_stock = mysqli_query($conn, "UPDATE products
                                                         SET stock = stock - $qty
                                                         WHERE id = $product_id AND stock >= $qty");

                    if (!$update_stock || mysqli_affected_rows($conn) === 0) {
                        throw new Exception("Stock update failed");
                    }
                }

                mysqli_commit($conn);
                unset($_SESSION['cart']);

                echo "<script>alert('Order placed successfully'); window.location='my_orders.php';</script>";
                exit();
            } catch (Exception $e) {
                mysqli_rollback($conn);
                $message .= "<div class='alert alert-danger rounded-4'>Could not place order. Please try again.</div>";
            }
        }
    }
}
?>

<div class="container py-5">
    <h2 class="fw-bold mb-4">Checkout</h2>

    <?php echo $message; ?>

    <div class="row g-4">
        <div class="col-md-7">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h4 class="fw-bold mb-3">Delivery Details</h4>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Full Name</label>
                        <input type="text" name="customer_name" class="form-control form-control-lg rounded-3"
                               value="<?php echo isset($_POST['customer_name']) ? htmlspecialchars($_POST['customer_name']) : ''; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Phone Number</label>
                        <input type="text" name="phone" class="form-control form-control-lg rounded-3"
                               value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Address</label>
                        <textarea name="address" class="form-control rounded-3" rows="4" required><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">City</label>
                            <input type="text" name="city" class="form-control form-control-lg rounded-3"
                                   value="<?php echo isset($_POST['city']) ? htmlspecialchars($_POST['city']) : ''; ?>" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Pincode</label>
                            <input type="text" name="pincode" class="form-control form-control-lg rounded-3"
                                   value="<?php echo isset($_POST['pincode']) ? htmlspecialchars($_POST['pincode']) : ''; ?>" required>
                        </div>
                    </div>

                    <button type="submit" name="place_order" class="btn btn-success btn-lg rounded-3">Place Order</button>
                </form>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h4 class="fw-bold mb-3">Order Summary</h4>

                <?php foreach ($order_products as $item): ?>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <div class="fw-semibold"><?php echo htmlspecialchars($item['product_name']); ?></div>
                            <small class="text-muted">Qty: <?php echo $item['qty']; ?> × ₹<?php echo $item['price']; ?></small>
                        </div>
                        <div class="fw-bold">₹<?php echo $item['subtotal']; ?></div>
                    </div>
                <?php endforeach; ?>

                <hr>
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Total</h5>
                    <h4 class="text-success fw-bold mb-0">₹<?php echo $total; ?></h4>
                </div>

                <?php if ($stock_error): ?>
                    <div class="alert alert-warning rounded-4 mt-3 mb-0">
                        Some cart quantities were adjusted to available stock.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>
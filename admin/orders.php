<?php
session_start();
require_once('../config/db.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$message = "";

if (isset($_POST['update_status'])) {
    $order_id = (int)$_POST['order_id'];
    $new_status = mysqli_real_escape_string($conn, $_POST['status']);

    $order_res = mysqli_query($conn, "SELECT * FROM orders WHERE id = $order_id");
    $order = mysqli_fetch_assoc($order_res);

    if ($order) {
        $old_status = $order['status'];
        $stock_returned = (int)$order['stock_returned'];

        mysqli_begin_transaction($conn);

        try {
            if ($new_status === 'Cancelled' && $stock_returned === 0) {
                $items_res = mysqli_query($conn, "
                    SELECT product_id, quantity
                    FROM order_items
                    WHERE order_id = $order_id
                ");

                while ($item = mysqli_fetch_assoc($items_res)) {
                    $product_id = (int)$item['product_id'];
                    $qty = (int)$item['quantity'];

                    $update_stock = mysqli_query($conn, "
                        UPDATE products
                        SET stock = stock + $qty
                        WHERE id = $product_id
                    ");

                    if (!$update_stock) {
                        throw new Exception("Failed to return stock");
                    }
                }

                $update_order = mysqli_query($conn, "
                    UPDATE orders
                    SET status = '$new_status', stock_returned = 1
                    WHERE id = $order_id
                ");

                if (!$update_order) {
                    throw new Exception("Failed to update order");
                }

                $message = "<div class='alert alert-success rounded-4'>Order cancelled and stock returned successfully.</div>";
            } else {
                $update_order = mysqli_query($conn, "
                    UPDATE orders
                    SET status = '$new_status'
                    WHERE id = $order_id
                ");

                if (!$update_order) {
                    throw new Exception("Failed to update order");
                }

                if ($old_status === 'Cancelled' && $new_status !== 'Cancelled') {
                    $message = "<div class='alert alert-warning rounded-4'>Order status changed, but returned stock was not deducted again automatically.</div>";
                } else {
                    $message = "<div class='alert alert-success rounded-4'>Order status updated successfully.</div>";
                }
            }

            mysqli_commit($conn);
        } catch (Exception $e) {
            mysqli_rollback($conn);
            $message = "<div class='alert alert-danger rounded-4'>Could not update order status.</div>";
        }
    }
}

$orders = mysqli_query($conn, "
    SELECT o.*, u.name AS account_name, u.email AS account_email
    FROM orders o
    JOIN users u ON o.user_id = u.id
    ORDER BY o.id DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8fafc;
            font-family: Arial, sans-serif;
        }
        .page-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.06);
            background: #fff;
        }
        .item-img {
            width: 55px;
            height: 55px;
            object-fit: cover;
            border-radius: 10px;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Manage Orders</h2>
            <p class="text-muted mb-0">View all customer orders, delivery details, and update order status.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="dashboard.php" class="btn btn-outline-secondary rounded-3">Back to Dashboard</a>
            <a href="../index.php" class="btn btn-primary rounded-3">View Website</a>
        </div>
    </div>

    <?php echo $message; ?>

    <?php if ($orders && mysqli_num_rows($orders) > 0): ?>
        <?php while($order = mysqli_fetch_assoc($orders)): ?>
            <?php
            $order_id = (int)$order['id'];

            $items = mysqli_query($conn, "
                SELECT oi.quantity, oi.price, p.product_name, p.image
                FROM order_items oi
                JOIN products p ON oi.product_id = p.id
                WHERE oi.order_id = $order_id
            ");
            ?>

            <div class="card page-card mb-4">
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-lg-8">
                            <div class="d-flex flex-wrap justify-content-between align-items-start mb-3">
                                <div>
                                    <h5 class="fw-bold mb-1">Order #<?php echo $order['id']; ?></h5>
                                    <p class="text-muted mb-1">Placed on <?php echo $order['created_at']; ?></p>
                                    <p class="mb-0">
                                        <strong>Account User:</strong> <?php echo htmlspecialchars($order['account_name']); ?>
                                        <span class="text-muted">(<?php echo htmlspecialchars($order['account_email']); ?>)</span>
                                    </p>
                                </div>

                                <div class="text-lg-end">
                                    <?php
                                    $status = $order['status'];
                                    $badgeClass = 'bg-secondary';

                                    if ($status == 'Pending') $badgeClass = 'bg-warning text-dark';
                                    elseif ($status == 'Processing') $badgeClass = 'bg-info text-dark';
                                    elseif ($status == 'Completed') $badgeClass = 'bg-success';
                                    elseif ($status == 'Cancelled') $badgeClass = 'bg-danger';
                                    ?>
                                    <span class="badge <?php echo $badgeClass; ?> px-3 py-2 rounded-pill">
                                        <?php echo htmlspecialchars($status); ?>
                                    </span>
                                </div>
                            </div>

                            <h6 class="fw-bold mb-3">Order Items</h6>

                            <?php if ($items && mysqli_num_rows($items) > 0): ?>
                                <?php while($item = mysqli_fetch_assoc($items)): ?>
                                    <div class="d-flex align-items-center border rounded-3 p-3 mb-3">
                                        <img src="../uploads/<?php echo htmlspecialchars($item['image']); ?>"
                                             alt="<?php echo htmlspecialchars($item['product_name']); ?>"
                                             class="item-img"
                                             onerror="this.src='https://via.placeholder.com/55?text=No';">

                                        <div class="ms-3 flex-grow-1">
                                            <h6 class="mb-1 fw-semibold"><?php echo htmlspecialchars($item['product_name']); ?></h6>
                                            <small class="text-muted">
                                                Qty: <?php echo $item['quantity']; ?> × ₹<?php echo $item['price']; ?>
                                            </small>
                                        </div>

                                        <div class="fw-bold text-success">
                                            ₹<?php echo $item['quantity'] * $item['price']; ?>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <div class="alert alert-light border rounded-4 mb-0">No items found for this order.</div>
                            <?php endif; ?>
                        </div>

                        <div class="col-lg-4">
                            <div class="bg-light rounded-4 p-3 mb-3">
                                <h6 class="fw-bold mb-3">Delivery Details</h6>
                                <p class="mb-2"><strong>Name:</strong> <?php echo htmlspecialchars($order['customer_name']); ?></p>
                                <p class="mb-2"><strong>Phone:</strong> <?php echo htmlspecialchars($order['phone']); ?></p>
                                <p class="mb-2"><strong>Address:</strong> <?php echo htmlspecialchars($order['address']); ?></p>
                                <p class="mb-2"><strong>City:</strong> <?php echo htmlspecialchars($order['city']); ?></p>
                                <p class="mb-3"><strong>Pincode:</strong> <?php echo htmlspecialchars($order['pincode']); ?></p>

                                <hr>

                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-semibold">Order Total</span>
                                    <span class="fw-bold text-success fs-5">₹<?php echo $order['total_amount']; ?></span>
                                </div>
                            </div>

                            <div class="bg-white border rounded-4 p-3">
                                <h6 class="fw-bold mb-3">Update Status</h6>
                                <form method="POST">
                                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">

                                    <div class="mb-3">
                                        <select name="status" class="form-select rounded-3">
                                            <option value="Pending" <?php if($order['status'] == 'Pending') echo 'selected'; ?>>Pending</option>
                                            <option value="Processing" <?php if($order['status'] == 'Processing') echo 'selected'; ?>>Processing</option>
                                            <option value="Completed" <?php if($order['status'] == 'Completed') echo 'selected'; ?>>Completed</option>
                                            <option value="Cancelled" <?php if($order['status'] == 'Cancelled') echo 'selected'; ?>>Cancelled</option>
                                        </select>
                                    </div>

                                    <button type="submit" name="update_status" class="btn btn-primary w-100 rounded-3">
                                        Update Order Status
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="alert alert-info rounded-4">No orders found.</div>
    <?php endif; ?>
</div>

</body>
</html>
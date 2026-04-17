<?php
session_start();
require_once('../config/db.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Counts
$product_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM products"))['total'] ?? 0;
$order_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders"))['total'] ?? 0;
$user_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role='customer'"))['total'] ?? 0;
$pending_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders WHERE status='Pending'"))['total'] ?? 0;

// Recent orders
$recent_orders = mysqli_query($conn, "
    SELECT orders.*, users.name AS user_name
    FROM orders
    JOIN users ON orders.user_id = users.id
    ORDER BY orders.id DESC
    LIMIT 5
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Pet Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f7fb;
            font-family: Arial, sans-serif;
        }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #1e293b, #0f172a);
            color: white;
            padding: 25px 15px;
        }
        .sidebar h2 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 30px;
            text-align: center;
        }
        .sidebar a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px 15px;
            margin-bottom: 10px;
            border-radius: 10px;
            transition: 0.3s;
        }
        .sidebar a:hover,
        .sidebar a.active {
            background: #2563eb;
            color: white;
        }
        .topbar {
            background: white;
            padding: 18px 25px;
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.06);
            margin-bottom: 25px;
        }
        .card-box {
            border: none;
            border-radius: 18px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.06);
            padding: 20px;
            color: white;
        }
        .bg-products { background: linear-gradient(135deg, #3b82f6, #1d4ed8); }
        .bg-orders { background: linear-gradient(135deg, #10b981, #059669); }
        .bg-users { background: linear-gradient(135deg, #f59e0b, #d97706); }
        .bg-pending { background: linear-gradient(135deg, #ef4444, #dc2626); }

        .card-box h5 {
            font-size: 16px;
            margin-bottom: 10px;
            opacity: 0.95;
        }
        .card-box h2 {
            font-size: 34px;
            font-weight: 700;
            margin: 0;
        }

        .section-card {
            background: white;
            border-radius: 18px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.06);
            padding: 20px;
        }

        .table thead th {
            background: #f1f5f9;
        }

        .badge-status {
            padding: 8px 12px;
            border-radius: 20px;
            font-size: 12px;
        }

        .quick-link {
            text-decoration: none;
            display: block;
            background: #fff;
            border-radius: 16px;
            padding: 18px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.06);
            color: #111827;
            font-weight: 600;
            transition: 0.3s;
        }
        .quick-link:hover {
            transform: translateY(-3px);
            color: #2563eb;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        
        <!-- Sidebar -->
        <div class="col-md-2 sidebar">
            <h2>Pet Shop Admin</h2>
            <a href="dashboard.php" class="active">Dashboard</a>
            <a href="add_product.php">Add Product</a>
            <a href="manage_products.php">Manage Products</a>
            <a href="orders.php">Manage Orders</a>
            <a href="../index.php">View Website</a>
            <a href="../logout.php">Logout</a>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 p-4">
            <div class="topbar d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="mb-1">Admin Dashboard</h3>
                    <p class="text-muted mb-0">Welcome back, manage your pet shop store smoothly.</p>
                </div>
                <div>
                    <span class="fw-semibold">Administrator</span>
                </div>
            </div>

            <!-- Stats -->
            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="card-box bg-products">
                        <h5>Total Products</h5>
                        <h2><?php echo $product_count; ?></h2>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card-box bg-orders">
                        <h5>Total Orders</h5>
                        <h2><?php echo $order_count; ?></h2>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card-box bg-users">
                        <h5>Total Customers</h5>
                        <h2><?php echo $user_count; ?></h2>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card-box bg-pending">
                        <h5>Pending Orders</h5>
                        <h2><?php echo $pending_count; ?></h2>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <a href="add_product.php" class="quick-link">Add New Product</a>
                </div>
                <div class="col-md-4">
                    <a href="manage_products.php" class="quick-link">Manage All Products</a>
                </div>
                <div class="col-md-4">
                    <a href="orders.php" class="quick-link">Track Customer Orders</a>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="section-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="mb-0">Recent Orders</h4>
                    <a href="orders.php" class="btn btn-sm btn-primary">View All</a>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Total Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($recent_orders && mysqli_num_rows($recent_orders) > 0): ?>
                                <?php while($row = mysqli_fetch_assoc($recent_orders)): ?>
                                    <tr>
                                        <td>#<?php echo $row['id']; ?></td>
                                        <td><?php echo htmlspecialchars($row['user_name']); ?></td>
                                        <td>₹<?php echo $row['total_amount']; ?></td>
                                        <td>
                                            <?php
                                            $status = $row['status'];
                                            $badgeClass = 'bg-secondary';
                                            if ($status == 'Pending') $badgeClass = 'bg-warning text-dark';
                                            elseif ($status == 'Processing') $badgeClass = 'bg-info text-dark';
                                            elseif ($status == 'Completed') $badgeClass = 'bg-success';
                                            elseif ($status == 'Cancelled') $badgeClass = 'bg-danger';
                                            ?>
                                            <span class="badge <?php echo $badgeClass; ?> badge-status">
                                                <?php echo $status; ?>
                                            </span>
                                        </td>
                                        <td><?php echo $row['created_at']; ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center">No recent orders found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
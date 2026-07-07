<?php
session_start();
require '../config/db.php';

// Admin check
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'Admin') {
    header("Location: ../index.php");
    exit();
}

// Count queries
$total_products  = pg_fetch_result(pg_query($conn, "SELECT COUNT(*) FROM \"ProductTbl\""), 0, 0);
$total_customers = pg_fetch_result(pg_query($conn, "SELECT COUNT(*) FROM \"UserTbl\" WHERE \"Role\"='User'"), 0, 0);
$total_categories = pg_fetch_result(pg_query($conn, "SELECT COUNT(*) FROM \"CategoryTbl\""), 0, 0);
$total_orders    = pg_fetch_result(pg_query($conn, "SELECT COUNT(*) FROM \"OrderTbl\""), 0, 0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Smart E-Shop</title>
    <link rel="stylesheet" href="../assets/css/style.css">
<style>
    body { display: flex; }
    .admin-info { font-size: 14px; color: #666; }
    .admin-info span { color: #AE3B8B; font-weight: 600; }
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="sidebar-logo">
        🛍️ Smart E-Shop
        <span>Admin Panel</span>
    </div>
    <div class="sidebar-menu">
        <a href="dashboard.php" class="active"><span class="icon">📊</span> Dashboard</a>
        <a href="products.php"><span class="icon">📦</span> Products</a>
        <a href="categories.php"><span class="icon">🗂️</span> Categories</a>
        <a href="orders.php"><span class="icon">🛒</span> Orders</a>
        <a href="customers.php"><span class="icon">👥</span> Customers</a>
        <a href="../logout.php"><span class="icon">🚪</span> Logout</a>
    </div>
</div>

<!-- Main Content -->
<div class="main">
    <div class="topbar">
        <h2>Dashboard Overview</h2>
        <div style="display:flex; align-items:center; gap:16px;">
            <div class="admin-info">Welcome, <span><?= $_SESSION['uname'] ?></span></div>
            <a href="../logout.php" class="logout-btn">Logout</a>
        </div>
    </div>

    <!-- Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon orange">📦</div>
            <div class="stat-info">
                <h3><?= $total_products ?></h3>
                <p>Total Products</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon blue">👥</div>
            <div class="stat-info">
                <h3><?= $total_customers ?></h3>
                <p>Total Customers</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green">🗂️</div>
            <div class="stat-info">
                <h3><?= $total_categories ?></h3>
                <p>Total Categories</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon purple">🛒</div>
            <div class="stat-info">
                <h3><?= $total_orders ?></h3>
                <p>Total Orders</p>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="card">
        <h3>Recent Orders</h3>
        <?php
        $orders = pg_query($conn, "SELECT o.\"OrderId\", u.\"Uname\", o.\"OrderDate\", o.\"TotalAmt\", o.\"Status\" 
                                   FROM \"OrderTbl\" o 
                                   JOIN \"UserTbl\" u ON o.\"UserId\" = u.\"Uid\" 
                                   ORDER BY o.\"OrderDate\" DESC LIMIT 10");
        ?>
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Amount</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (pg_num_rows($orders) > 0): ?>
                    <?php while ($row = pg_fetch_assoc($orders)): ?>
                    <tr>
                        <td>#<?= $row['OrderId'] ?></td>
                        <td><?= $row['Uname'] ?></td>
                        <td><?= date('d M Y', strtotime($row['OrderDate'])) ?></td>
                        <td>Rs. <?= number_format($row['TotalAmt']) ?></td>
                        <td><span class="badge <?= strtolower($row['Status']) ?>"><?= $row['Status'] ?></span></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5" style="text-align:center; color:#aaa;">No orders yet</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
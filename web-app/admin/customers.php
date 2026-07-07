<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'Admin') {
    header("Location: ../index.php");
    exit();
}

$customers = pg_query($conn, "SELECT u.*, COUNT(o.\"OrderId\") as total_orders 
                               FROM \"UserTbl\" u 
                               LEFT JOIN \"OrderTbl\" o ON u.\"Uid\" = o.\"UserId\" 
                               WHERE u.\"Role\"='User' 
                               GROUP BY u.\"Uid\" 
                               ORDER BY u.\"Uid\" DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customers - Smart E-Shop</title>
    <link rel="stylesheet" href="../assets/css/style.css">
<style>
    body { display: flex; }
    .avatar { width: 36px; height: 36px; background: #AE3B8B; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 14px; margin-right: 8px; }
    .badge-orders { padding: 4px 10px; border-radius: 20px; background: #f3e8ff; color: #AE3B8B; font-size: 12px; font-weight: 600; }
</style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-logo">🛍️ Smart E-Shop <span>Admin Panel</span></div>
    <div class="sidebar-menu">
        <a href="dashboard.php"><span>📊</span> Dashboard</a>
        <a href="products.php"><span>📦</span> Products</a>
        <a href="categories.php"><span>🗂️</span> Categories</a>
        <a href="orders.php"><span>🛒</span> Orders</a>
        <a href="customers.php" class="active"><span>👥</span> Customers</a>
        <a href="../logout.php"><span>🚪</span> Logout</a>
    </div>
</div>

<div class="main">
    <div class="topbar"><h2>👥 Customers</h2></div>

    <div class="card">
        <h3>All Customers (<?= pg_num_rows($customers) ?>)</h3>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Customer</th>
                    <th>Email</th>
                    <th>Total Orders</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = pg_fetch_assoc($customers)): ?>
                <tr>
                    <td><?= $row['Uid'] ?></td>
                    <td>
                        <span class="avatar"><?= strtoupper(substr($row['Uname'], 0, 1)) ?></span>
                        <?= $row['Uname'] ?>
                    </td>
                    <td><?= $row['Uemail'] ?></td>
                    <td><span class="badge-orders"><?= $row['total_orders'] ?> orders</span></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
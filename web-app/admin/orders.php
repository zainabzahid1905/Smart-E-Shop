<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'Admin') {
    header("Location: ../index.php");
    exit();
}

// Update Order Status
if (isset($_POST['update_status'])) {
    $oid    = $_POST['order_id'];
    $status = $_POST['status'];
    pg_query($conn, "UPDATE \"OrderTbl\" SET \"Status\"='$status' WHERE \"OrderId\"=$oid");
    $success = "Order status updated!";
}

$orders = pg_query($conn, "SELECT o.*, u.\"Uname\", u.\"Uemail\" 
                            FROM \"OrderTbl\" o 
                            JOIN \"UserTbl\" u ON o.\"UserId\" = u.\"Uid\" 
                            ORDER BY o.\"OrderDate\" DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Orders - Smart E-Shop</title>
    <link rel="stylesheet" href="../assets/css/style.css">
<style>
    body { display: flex; }
    .order-info { display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:20px; }
    .order-info div { background:#f8f8f8; padding:12px; border-radius:8px; font-size:13px; }
    .order-info div span { display:block; color:#888; font-size:11px; margin-bottom:4px; }
    .order-info div strong { color:#333; }
    .modal { width: 600px; }
</style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-logo">🛍️ Smart E-Shop <span>Admin Panel</span></div>
    <div class="sidebar-menu">
        <a href="dashboard.php"><span>📊</span> Dashboard</a>
        <a href="products.php"><span>📦</span> Products</a>
        <a href="categories.php"><span>🗂️</span> Categories</a>
        <a href="orders.php" class="active"><span>🛒</span> Orders</a>
        <a href="customers.php"><span>👥</span> Customers</a>
        <a href="../logout.php"><span>🚪</span> Logout</a>
    </div>
</div>

<div class="main">
    <div class="topbar"><h2>🛒 Manage Orders</h2></div>

    <div class="card">
        <h3>All Orders (<?= pg_num_rows($orders) ?>)</h3>
        <?php if (isset($success)): ?><div class="success"><?= $success ?></div><?php endif; ?>
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Update</th>
                    <th>Details</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = pg_fetch_assoc($orders)): ?>
                <tr>
                    <td>#<?= $row['OrderId'] ?></td>
                    <td>
                        <strong><?= $row['Uname'] ?></strong><br>
                        <span style="color:#aaa; font-size:12px;"><?= $row['Uemail'] ?></span>
                    </td>
                    <td><?= date('d M Y', strtotime($row['OrderDate'])) ?></td>
                    <td><strong>Rs. <?= number_format($row['TotalAmt']) ?></strong></td>
                    <td><span class="badge <?= strtolower($row['Status']) ?>"><?= $row['Status'] ?></span></td>
                    <td>
                        <form method="POST" style="display:flex; gap:6px;">
                            <input type="hidden" name="order_id" value="<?= $row['OrderId'] ?>">
                            <select name="status" class="status-select">
                                <option value="Pending"   <?= $row['Status']=='Pending'   ? 'selected':'' ?>>Pending</option>
                                <option value="Delivered" <?= $row['Status']=='Delivered' ? 'selected':'' ?>>Delivered</option>
                                <option value="Cancelled" <?= $row['Status']=='Cancelled' ? 'selected':'' ?>>Cancelled</option>
                            </select>
                            <button type="submit" name="update_status" class="btn-sm">Update</button>
                        </form>
                    </td>
                    <td>
                        <button class="btn-view" onclick="viewOrder(<?= $row['OrderId'] ?>)">👁️ View</button>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Order Details Modal -->
<div class="modal-bg" id="orderModal">
    <div class="modal">
        <button class="modal-close" onclick="closeModal()">✕</button>
        <h3>🧾 Order Details</h3>
        <div id="modal-content">Loading...</div>
    </div>
</div>

<script>
function viewOrder(orderId) {
    document.getElementById('orderModal').classList.add('show');
    document.getElementById('modal-content').innerHTML = 'Loading...';

    fetch('get_order.php?id=' + orderId)
        .then(r => r.text())
        .then(html => {
            document.getElementById('modal-content').innerHTML = html;
        });
}
function closeModal() {
    document.getElementById('orderModal').classList.remove('show');
}
</script>

</body>
</html>
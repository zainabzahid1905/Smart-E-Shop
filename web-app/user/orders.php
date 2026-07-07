<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['uid']) || $_SESSION['role'] != 'User') {
    header("Location: ../index.php");
    exit();
}

$uid = $_SESSION['uid'];

$orders = pg_query($conn, "SELECT o.*, COUNT(od.\"OrderDetailId\") as item_count
                            FROM \"OrderTbl\" o
                            LEFT JOIN \"OrderDetailsTbl\" od ON o.\"OrderId\"=od.\"OrderId\"
                            WHERE o.\"UserId\"=$uid
                            GROUP BY o.\"OrderId\"
                            ORDER BY o.\"OrderDate\" DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Orders - Smart E-Shop</title>
    <link rel="stylesheet" href="../assets/css/style.css">
<style>
    body { display: block; }
    .navbar { background: linear-gradient(135deg, #AE3B8B, #1C5789); padding: 0 30px; display: flex; align-items: center; justify-content: space-between; height: 60px; position: sticky; top: 0; z-index: 100; }
    .navbar-logo { color: white; font-size: 22px; font-weight: 700; text-decoration: none; }
    .navbar-right { display: flex; align-items: center; gap: 12px; }
    .navbar-right a { color: white; text-decoration: none; font-size: 14px; background: rgba(255,255,255,0.2); padding: 8px 16px; border-radius: 20px; }
    .container { max-width: 800px; margin: 30px auto; padding: 0 20px; }
    .page-title { font-size: 22px; font-weight: 600; color: #1C5789; margin-bottom: 20px; }
    .order-card { background: white; border-radius: 12px; padding: 20px 24px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); margin-bottom: 16px; display: flex; align-items: center; justify-content: space-between; gap: 16px; }
    .order-left { flex: 1; }
    .order-id   { font-size: 16px; font-weight: 700; color: #1C5789; margin-bottom: 6px; }
    .order-meta { font-size: 13px; color: #888; display: flex; gap: 16px; flex-wrap: wrap; }
    .order-amount { font-size: 18px; font-weight: 700; color: #AE3B8B; text-align: right; min-width: 120px; }
    .order-amount small { display: block; font-size: 12px; color: #aaa; font-weight: 400; margin-bottom: 4px; }
    .view-btn { padding: 9px 18px; background: linear-gradient(135deg, #AE3B8B, #1C5789); color: white; border: none; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; text-decoration: none; white-space: nowrap; }
    .view-btn:hover { opacity: 0.9; }
    .empty-orders { background: white; border-radius: 12px; padding: 60px 20px; text-align: center; box-shadow: 0 2px 10px rgba(0,0,0,0.06); }
    .empty-orders .icon { font-size: 64px; margin-bottom: 16px; }
    .empty-orders p { font-size: 16px; color: #aaa; margin-bottom: 20px; }
    .shop-btn { padding: 12px 28px; background: linear-gradient(135deg, #AE3B8B, #1C5789); color: white; border-radius: 10px; text-decoration: none; font-weight: 600; font-size: 14px; }
    .modal-bg { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:999; justify-content:center; align-items:center; }
    .modal-bg.show { display:flex; }
    .modal { background:white; border-radius:12px; padding:28px; width:620px; max-height:90vh; overflow-y:auto; }
    .modal-top { display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; }
    .modal-top h3 { font-size:18px; font-weight:600; color:#1C5789; }
    .modal-close { background:none; border:none; font-size:24px; cursor:pointer; color:#888; }
    .detail-info { display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-bottom:20px; }
    .detail-box { background:#f8f8f8; padding:12px 14px; border-radius:8px; }
    .detail-box span { font-size:11px; color:#888; display:block; margin-bottom:3px; }
    .detail-box strong { font-size:13px; color:#333; }
    .grand-total { display:flex; justify-content:space-between; font-size:16px; font-weight:700; color:#AE3B8B; padding-top:14px; border-top:2px dashed #f0f0f0; margin-top:10px; }
    .print-btn { width:100%; padding:12px; background: linear-gradient(135deg, #AE3B8B, #1C5789); color:white; border:none; border-radius:8px; font-size:14px; font-weight:600; cursor:pointer; margin-top:16px; }
</style>
</head>
<body>

<nav class="navbar">
    <a href="home.php" class="navbar-logo">🛍️ Smart E-Shop</a>
    <div class="navbar-right">
        <a href="cart.php">🛒 Cart</a>
        <a href="home.php">🛍️ Shop</a>
        <a href="../logout.php">Logout</a>
    </div>
</nav>

<div class="container">
    <div class="page-title">📋 My Orders</div>

    <?php if (pg_num_rows($orders) > 0): ?>
        <?php while ($order = pg_fetch_assoc($orders)): ?>
        <div class="order-card">
            <div class="order-left">
                <div class="order-id">Order #<?= str_pad($order['OrderId'], 5, '0', STR_PAD_LEFT) ?></div>
                <div class="order-meta">
                    <span>📅 <?= date('d M Y, h:i A', strtotime($order['OrderDate'])) ?></span>
                    <span>📦 <?= $order['item_count'] ?> item(s)</span>
                </div>
                <span class="badge <?= strtolower($order['Status']) ?>"><?= $order['Status'] ?></span>
            </div>
            <div class="order-amount">
                <small>Total</small>
                Rs. <?= number_format($order['TotalAmt']) ?>
            </div>
            <button class="view-btn" onclick="viewOrder(<?= $order['OrderId'] ?>)">👁️ View</button>
        </div>
        <?php endwhile; ?>

    <?php else: ?>
        <div class="empty-orders">
            <div class="icon">📋</div>
            <p>You haven't placed any orders yet!</p>
            <a href="home.php" class="shop-btn">Start Shopping</a>
        </div>
    <?php endif; ?>
</div>

<!-- Order Detail Modal -->
<div class="modal-bg" id="orderModal">
    <div class="modal">
        <div class="modal-top">
            <h3>🧾 Order Details</h3>
            <button class="modal-close" onclick="closeModal()">✕</button>
        </div>
        <div id="modal-body">Loading...</div>
    </div>
</div>

<script>
function viewOrder(id) {
    document.getElementById('orderModal').classList.add('show');
    document.getElementById('modal-body').innerHTML = 'Loading...';
    fetch('order_detail.php?id=' + id)
        .then(r => r.text())
        .then(html => {
            document.getElementById('modal-body').innerHTML = html;
        });
}
function closeModal() {
    document.getElementById('orderModal').classList.remove('show');
}
</script>

</body>
</html>
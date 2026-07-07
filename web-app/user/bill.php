<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['uid']) || $_SESSION['role'] != 'User') {
    header("Location: ../index.php");
    exit();
}

$order_id = $_GET['order_id'];
$uid = $_SESSION['uid'];

$order = pg_fetch_assoc(pg_query($conn,
    "SELECT o.*, u.\"Uname\", u.\"Uemail\"
     FROM \"OrderTbl\" o
     JOIN \"UserTbl\" u ON o.\"UserId\"=u.\"Uid\"
     WHERE o.\"OrderId\"=$order_id AND o.\"UserId\"=$uid"));

if (!$order) {
    header("Location: home.php");
    exit();
}

$details = pg_query($conn,
    "SELECT od.*, p.\"ProdName\", p.\"ImagePath\"
     FROM \"OrderDetailsTbl\" od
     JOIN \"ProductTbl\" p ON od.\"ProdId\"=p.\"ProdId\"
     WHERE od.\"OrderId\"=$order_id");

$items = [];
while ($row = pg_fetch_assoc($details)) {
    $row['subtotal'] = $row['Price'] * $row['Quantity'];
    $items[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Confirmed - Smart E-Shop</title>
   <link rel="stylesheet" href="../assets/css/style.css">
<style>
    body { 
        display: block;
        background:
            linear-gradient(rgba(26,26,46,0.92), rgba(28,87,137,0.88)),
            url('https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?w=1600') center/cover no-repeat fixed;
    }
    .navbar { background: linear-gradient(135deg, #AE3B8B, #1C5789); padding: 0 30px; display: flex; align-items: center; justify-content: space-between; height: 60px; }
    .navbar-logo { color: white; font-size: 22px; font-weight: 700; text-decoration: none; }
    .navbar-right { display: flex; gap: 12px; }
    .navbar-right a { color: white; text-decoration: none; font-size: 14px; background: rgba(255,255,255,0.2); padding: 8px 16px; border-radius: 20px; }
    .container { max-width: 700px; margin: 30px auto; padding: 0 20px; }

    .success-banner { background: rgba(174,59,139,0.15); border: 2px solid #AE3B8B; border-radius: 12px; padding: 24px; text-align: center; margin-bottom: 24px; backdrop-filter: blur(10px); }
    .success-banner .icon { font-size: 48px; margin-bottom: 10px; }
    .success-banner h2 { font-size: 22px; color: #E17888; margin-bottom: 6px; }
    .success-banner p  { font-size: 14px; color: rgba(255,255,255,0.7); }

    .card { background: rgba(255,255,255,0.07); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 24px; margin-bottom: 20px; }

    .bill-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px; padding-bottom: 16px; border-bottom: 2px dashed rgba(255,255,255,0.15); }
    .bill-shop h2 { font-size: 22px; font-weight: 700; color: #E17888; }
    .bill-shop p  { font-size: 12px; color: rgba(255,255,255,0.5); margin-top: 3px; }
    .bill-meta    { text-align: right; font-size: 13px; color: rgba(255,255,255,0.6); }
    .bill-meta strong { color: white; }

    .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 20px; }
    .info-box { background: rgba(255,255,255,0.08); padding: 12px 16px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.08); }
    .info-box span { font-size: 11px; color: rgba(255,255,255,0.5); display: block; margin-bottom: 4px; }
    .info-box strong { font-size: 13px; color: white; }

    .status-badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; background: rgba(174,59,139,0.3); color: #E17888; }

    table { width: 100%; border-collapse: collapse; }
    th { background: rgba(174,59,139,0.3); color: white; padding: 10px 14px; text-align: left; font-size: 12px; text-transform: uppercase; }
    td { padding: 11px 14px; font-size: 13px; color: rgba(255,255,255,0.8); border-bottom: 1px solid rgba(255,255,255,0.06); vertical-align: middle; }
    tr:last-child td { border-bottom: none; }

    .bill-footer { border-top: 2px dashed rgba(255,255,255,0.15); padding-top: 16px; }
    .total-row { display: flex; justify-content: space-between; font-size: 20px; font-weight: 700; color: #E17888; }

    .actions { display: flex; gap: 12px; margin-top: 10px; }
    .btn-primary { flex: 1; padding: 13px; background: linear-gradient(135deg, #AE3B8B, #1C5789); color: white; border: none; border-radius: 10px; font-size: 14px; font-weight: 600; cursor: pointer; text-align: center; text-decoration: none; }
    .btn-outline { flex: 1; padding: 13px; background: rgba(255,255,255,0.05); color: #E17888; border: 2px solid #AE3B8B; border-radius: 10px; font-size: 14px; font-weight: 600; cursor: pointer; text-align: center; text-decoration: none; }
    .btn-primary:hover, .btn-outline:hover { opacity: 0.9; }

    .prod-img { width: 40px; height: 40px; object-fit: cover; border-radius: 6px; vertical-align: middle; margin-right: 8px; }

    @media print { 
        .navbar, .actions, .success-banner { display: none; } 
        body { background: white; } 
        .container { margin: 0; }
        .card { background: white; border: 1px solid #ddd; }
        td, th { color: #333; }
    }
</style>
</head>
<body>

<nav class="navbar">
    <a href="home.php" class="navbar-logo">🛍️ Smart E-Shop</a>
    <div class="navbar-right">
        <a href="orders.php">My Orders</a>
        <a href="home.php">🛍️ Shop More</a>
    </div>
</nav>

<div class="container">

    <!-- Success Banner -->
    <div class="success-banner">
        <div class="icon">🎉</div>
        <h2>Order Placed Successfully!</h2>
        <p>Thank you <?= $order['Uname'] ?>! Your order #<?= $order_id ?> has been confirmed.</p>
    </div>

    <!-- Bill Card -->
    <div class="card">
        <!-- Bill Header -->
        <div class="bill-header">
            <div class="bill-shop">
                <h2>🛍️ Smart E-Shop</h2>
                <p>Your one-stop shopping destination</p>
            </div>
            <div class="bill-meta">
                <div><strong>Invoice #<?= str_pad($order_id, 5, '0', STR_PAD_LEFT) ?></strong></div>
                <div style="margin-top:6px;">Date: <?= date('d M Y', strtotime($order['OrderDate'])) ?></div>
                <div style="margin-top:4px;"><span class="status-badge"><?= $order['Status'] ?></span></div>
            </div>
        </div>

        <!-- Customer Info -->
        <div class="info-grid">
            <div class="info-box">
                <span>Customer Name</span>
                <strong><?= $order['Uname'] ?></strong>
            </div>
            <div class="info-box">
                <span>Email</span>
                <strong><?= $order['Uemail'] ?></strong>
            </div>
            <div class="info-box">
                <span>Payment Method</span>
                <strong>Cash on Delivery</strong>
            </div>
            <div class="info-box">
                <span>Order Date</span>
                <strong><?= date('d M Y, h:i A', strtotime($order['OrderDate'])) ?></strong>
            </div>
        </div>

        <!-- Items Table -->
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td>
                        <?php if ($item['ImagePath']): ?>
                            <img src="../assets/images/<?= $item['ImagePath'] ?>" class="prod-img">
                        <?php endif; ?>
                        <?= $item['ProdName'] ?>
                    </td>
                    <td><?= $item['Quantity'] ?></td>
                    <td>Rs. <?= number_format($item['Price']) ?></td>
                    <td>Rs. <?= number_format($item['subtotal']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Total -->
        <div class="bill-footer">
            <div class="total-row">
                <span>Total Amount</span>
                <span>Rs. <?= number_format($order['TotalAmt']) ?></span>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="actions">
        <a href="home.php" class="btn-outline">🛍️ Continue Shopping</a>
        <button onclick="window.print()" class="btn-primary">🖨️ Print Invoice</button>
    </div>

</div>
</body>
</html>
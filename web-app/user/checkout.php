<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['uid']) || $_SESSION['role'] != 'User') {
    header("Location: ../index.php");
    exit();
}

$uid = $_SESSION['uid'];

// Cart items fetch
$cart_items = pg_query($conn, "SELECT c.*, p.\"ProdName\", p.\"ProdPrice\", p.\"ImagePath\"
                                FROM \"CartTbl\" c
                                JOIN \"ProductTbl\" p ON c.\"ProdId\"=p.\"ProdId\"
                                WHERE c.\"UserId\"=$uid");

$total = 0;
$items = [];
while ($row = pg_fetch_assoc($cart_items)) {
    $row['subtotal'] = $row['ProdPrice'] * $row['Quantity'];
    $total += $row['subtotal'];
    $items[] = $row;
}

// Agar cart empty ho
if (count($items) == 0) {
    header("Location: cart.php");
    exit();
}

// Place Order
if (isset($_POST['place_order'])) {
    // Order insert
    $order = pg_query($conn, "INSERT INTO \"OrderTbl\" (\"UserId\",\"OrderDate\",\"TotalAmt\",\"Status\")
                               VALUES ($uid, NOW(), $total, 'Pending') RETURNING \"OrderId\"");
    $order_id = pg_fetch_result($order, 0, 0);

    // Order details insert + qty update
    foreach ($items as $item) {
        pg_query($conn, "INSERT INTO \"OrderDetailsTbl\" (\"OrderId\",\"ProdId\",\"Quantity\",\"Price\")
                         VALUES ($order_id, {$item['ProdId']}, {$item['Quantity']}, {$item['ProdPrice']})");
        pg_query($conn, "UPDATE \"ProductTbl\" SET \"ProdQty\"=\"ProdQty\"-{$item['Quantity']} WHERE \"ProdId\"={$item['ProdId']}");
    }

    // Cart clear
    pg_query($conn, "DELETE FROM \"CartTbl\" WHERE \"UserId\"=$uid");

    // Bill page pe bhejo
    header("Location: bill.php?order_id=$order_id");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout - Smart E-Shop</title>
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
    .navbar-right a { color: white; text-decoration: none; font-size: 14px; background: rgba(255,255,255,0.2); padding: 8px 16px; border-radius: 20px; }
    .container { max-width: 800px; margin: 30px auto; padding: 0 20px; }
    .page-title { font-size: 22px; font-weight: 600; color: white; margin-bottom: 20px; }
    .card { background: rgba(255,255,255,0.07); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 24px; margin-bottom: 20px; }
    .card h3 { font-size: 16px; font-weight: 600; color: white; margin-bottom: 16px; }
    .order-item { display: flex; align-items: center; gap: 14px; padding: 12px 0; border-bottom: 1px solid rgba(255,255,255,0.08); }
    .order-item:last-child { border-bottom: none; }
    .order-item img { width: 60px; height: 60px; object-fit: cover; border-radius: 8px; }
    .order-item-placeholder { width: 60px; height: 60px; background: rgba(174,59,139,0.2); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 24px; }
    .order-item-info { flex: 1; }
    .order-item-name { font-size: 14px; font-weight: 600; color: white; }
    .order-item-qty  { font-size: 12px; color: rgba(255,255,255,0.6); margin-top: 3px; }
    .order-item-price { font-size: 14px; font-weight: 700; color: #E17888; }
    .summary-row { display: flex; justify-content: space-between; font-size: 14px; color: rgba(255,255,255,0.6); margin-bottom: 10px; }
    .summary-total { display: flex; justify-content: space-between; font-size: 18px; font-weight: 700; color: white; border-top: 2px solid rgba(255,255,255,0.1); padding-top: 14px; margin-top: 6px; }
    .info-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid rgba(255,255,255,0.08); font-size: 14px; }
    .info-row span:first-child { color: rgba(255,255,255,0.6); }
    .info-row span:last-child  { font-weight: 600; color: white; }
    .cod-badge { display: inline-flex; align-items: center; gap: 8px; background: rgba(174,59,139,0.2); color: #E17888; border: 1px solid #AE3B8B; padding: 12px 16px; border-radius: 10px; font-size: 14px; font-weight: 600; margin-bottom: 16px; }
    .place-btn { width: 100%; padding: 15px; background: linear-gradient(135deg, #AE3B8B, #1C5789); color: white; border: none; border-radius: 10px; font-size: 16px; font-weight: 700; cursor: pointer; margin-top: 10px; }
    .place-btn:hover { opacity: 0.9; }
</style>
</head>
<body>

<nav class="navbar">
    <a href="home.php" class="navbar-logo">🛍️ Smart E-Shop</a>
    <div class="navbar-right">
        <a href="cart.php">← Back to Cart</a>
    </div>
</nav>

<div class="container">
    <div class="page-title">✅ Checkout</div>

    <!-- Order Items -->
    <div class="card">
        <h3>📦 Order Items (<?= count($items) ?>)</h3>
        <?php foreach ($items as $item): ?>
        <div class="order-item">
            <?php if ($item['ImagePath']): ?>
                <img src="../assets/images/<?= $item['ImagePath'] ?>">
            <?php else: ?>
                <div class="order-item-placeholder">📦</div>
            <?php endif; ?>
            <div class="order-item-info">
                <div class="order-item-name"><?= $item['ProdName'] ?></div>
                <div class="order-item-qty">Qty: <?= $item['Quantity'] ?> × Rs. <?= number_format($item['ProdPrice']) ?></div>
            </div>
            <div class="order-item-price">Rs. <?= number_format($item['subtotal']) ?></div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Customer Info -->
    <div class="card">
        <h3>👤 Customer Info</h3>
        <?php
        $user = pg_fetch_assoc(pg_query($conn, "SELECT * FROM \"UserTbl\" WHERE \"Uid\"=$uid"));
        ?>
        <div class="info-row"><span>Name</span><span><?= $user['Uname'] ?></span></div>
        <div class="info-row"><span>Email</span><span><?= $user['Uemail'] ?></span></div>
    </div>

    <!-- Payment -->
    <div class="card">
        <h3>💳 Payment Method</h3>
        <div class="cod-badge">✅ Cash on Delivery (COD)</div>

        <!-- Total Summary -->
        <?php foreach ($items as $item): ?>
        <div class="summary-row">
            <span><?= $item['ProdName'] ?> × <?= $item['Quantity'] ?></span>
            <span>Rs. <?= number_format($item['subtotal']) ?></span>
        </div>
        <?php endforeach; ?>
        <div class="summary-total">
            <span>Total Amount</span>
            <span>Rs. <?= number_format($total) ?></span>
        </div>

        <form method="POST">
            <button type="submit" name="place_order" class="place-btn">
                🛍️ Place Order — Rs. <?= number_format($total) ?>
            </button>
        </form>
    </div>
</div>

</body>
</html>
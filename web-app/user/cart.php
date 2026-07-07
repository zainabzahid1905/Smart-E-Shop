<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['uid']) || $_SESSION['role'] != 'User') {
    header("Location: ../index.php");
    exit();
}

$uid = $_SESSION['uid'];

// Add to Cart
if (isset($_POST['add_to_cart'])) {
    $pid = $_POST['prod_id'];
    $check = pg_query($conn, "SELECT * FROM \"CartTbl\" WHERE \"UserId\"=$uid AND \"ProdId\"=$pid");
    if (pg_num_rows($check) > 0) {
        pg_query($conn, "UPDATE \"CartTbl\" SET \"Quantity\"=\"Quantity\"+1 WHERE \"UserId\"=$uid AND \"ProdId\"=$pid");
    } else {
        pg_query($conn, "INSERT INTO \"CartTbl\" (\"UserId\",\"ProdId\",\"Quantity\") VALUES ($uid,$pid,1)");
    }
    header("Location: cart.php");
    exit();
}

// Remove from Cart
if (isset($_GET['remove'])) {
    $pid = $_GET['remove'];
    pg_query($conn, "DELETE FROM \"CartTbl\" WHERE \"UserId\"=$uid AND \"ProdId\"=$pid");
    header("Location: cart.php");
    exit();
}

// Update Quantity
if (isset($_POST['update_qty'])) {
    $pid = $_POST['prod_id'];
    $qty = $_POST['qty'];
    if ($qty <= 0) {
        pg_query($conn, "DELETE FROM \"CartTbl\" WHERE \"UserId\"=$uid AND \"ProdId\"=$pid");
    } else {
        pg_query($conn, "UPDATE \"CartTbl\" SET \"Quantity\"=$qty WHERE \"UserId\"=$uid AND \"ProdId\"=$pid");
    }
    header("Location: cart.php");
    exit();
}

$cart_items = pg_query($conn, "SELECT c.*, p.\"ProdName\", p.\"ProdPrice\", p.\"ImagePath\", p.\"ProdQty\"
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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cart - Smart E-Shop</title>
    <link rel="stylesheet" href="../assets/css/style.css">
<style>
    body { display: block; }
    .navbar { background: linear-gradient(135deg, #AE3B8B, #1C5789); padding: 0 30px; display: flex; align-items: center; justify-content: space-between; height: 60px; }
    .navbar-logo { color: white; font-size: 22px; font-weight: 700; text-decoration: none; }
    .navbar-right { display: flex; align-items: center; gap: 16px; }
    .navbar-right a { color: white; text-decoration: none; font-size: 14px; }
    .back-btn { background: rgba(255,255,255,0.2); padding: 8px 16px; border-radius: 20px; }
    .container { max-width: 900px; margin: 30px auto; padding: 0 20px; }
    .page-title { font-size: 22px; font-weight: 600; color: #1C5789; margin-bottom: 20px; }
    .cart-layout { display: grid; grid-template-columns: 1fr 300px; gap: 20px; }
    .cart-item { display: flex; gap: 16px; align-items: center; padding: 16px 0; border-bottom: 1px solid #f0f0f0; }
    .cart-item:last-child { border-bottom: none; }
    .cart-item img { width: 80px; height: 80px; object-fit: cover; border-radius: 10px; }
    .cart-item-placeholder { width: 80px; height: 80px; background: #f3e8ff; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 28px; }
    .item-info { flex: 1; }
    .item-name  { font-size: 15px; font-weight: 600; color: #333; margin-bottom: 4px; }
    .item-price { font-size: 14px; color: #AE3B8B; font-weight: 600; margin-bottom: 10px; }
    .qty-control { display: flex; align-items: center; gap: 8px; }
    .qty-control form { display: inline; }
    .qty-btn { width: 30px; height: 30px; border: 1.5px solid #ddd; background: white; border-radius: 6px; font-size: 16px; cursor: pointer; display: flex; align-items: center; justify-content: center; }
    .qty-btn:hover { border-color: #AE3B8B; color: #AE3B8B; }
    .qty-num { font-size: 15px; font-weight: 600; min-width: 24px; text-align: center; }
    .remove-btn { color: #341514; font-size: 13px; text-decoration: none; margin-left: auto; }
    .remove-btn:hover { text-decoration: underline; }
    .item-subtotal { font-size: 15px; font-weight: 700; color: #333; min-width: 80px; text-align: right; }
    .summary-title { font-size: 16px; font-weight: 600; color: #1C5789; margin-bottom: 16px; }
    .summary-row { display: flex; justify-content: space-between; font-size: 14px; color: #666; margin-bottom: 10px; }
    .summary-total { display: flex; justify-content: space-between; font-size: 17px; font-weight: 700; color: #333; border-top: 2px solid #f0f0f0; padding-top: 14px; margin-top: 10px; }
    .checkout-btn { width: 100%; padding: 14px; background: linear-gradient(135deg, #AE3B8B, #1C5789); color: white; border: none; border-radius: 10px; font-size: 15px; font-weight: 700; cursor: pointer; margin-top: 16px; }
    .checkout-btn:hover { opacity: 0.9; }
    .empty-cart { text-align: center; padding: 60px 20px; }
    .empty-cart .icon { font-size: 64px; margin-bottom: 16px; }
    .empty-cart p { font-size: 16px; color: #aaa; margin-bottom: 20px; }
    .shop-btn { padding: 12px 28px; background: linear-gradient(135deg, #AE3B8B, #1C5789); color: white; border-radius: 10px; text-decoration: none; font-weight: 600; }
</style>
</head>
<body>

<nav class="navbar">
    <a href="home.php" class="navbar-logo">🛍️ Smart E-Shop</a>
    <div class="navbar-right">
        <a href="orders.php">My Orders</a>
        <a href="home.php" class="back-btn">← Continue Shopping</a>
        <a href="../logout.php" style="background:rgba(255,255,255,0.2); padding:8px 14px; border-radius:20px;">Logout</a>
    </div>
</nav>

<div class="container">
    <div class="page-title">🛒 My Cart (<?= count($items) ?> items)</div>

    <?php if (count($items) > 0): ?>
    <div class="cart-layout">
        <!-- Cart Items -->
        <div class="card">
            <?php foreach ($items as $item): ?>
            <div class="cart-item">
                <?php if ($item['ImagePath']): ?>
                    <img src="../assets/images/<?= $item['ImagePath'] ?>">
                <?php else: ?>
                    <div class="cart-item-placeholder">📦</div>
                <?php endif; ?>
                <div class="item-info">
                    <div class="item-name"><?= $item['ProdName'] ?></div>
                    <div class="item-price">Rs. <?= number_format($item['ProdPrice']) ?> each</div>
                    <div class="qty-control">
                        <!-- Decrease -->
                        <form method="POST">
                            <input type="hidden" name="prod_id" value="<?= $item['ProdId'] ?>">
                            <input type="hidden" name="qty" value="<?= $item['Quantity'] - 1 ?>">
                            <button type="submit" name="update_qty" class="qty-btn">−</button>
                        </form>
                        <span class="qty-num"><?= $item['Quantity'] ?></span>
                        <!-- Increase -->
                        <form method="POST">
                            <input type="hidden" name="prod_id" value="<?= $item['ProdId'] ?>">
                            <input type="hidden" name="qty" value="<?= $item['Quantity'] + 1 ?>">
                            <button type="submit" name="update_qty" class="qty-btn">+</button>
                        </form>
                    </div>
                </div>
                <div class="item-subtotal">Rs. <?= number_format($item['subtotal']) ?></div>
                <a href="cart.php?remove=<?= $item['ProdId'] ?>" class="remove-btn"
                   onclick="return confirm('Remove this item?')">🗑️ Remove</a>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Order Summary -->
        <div class="card">
            <div class="summary-title">Order Summary</div>
            <?php foreach ($items as $item): ?>
            <div class="summary-row">
                <span><?= $item['ProdName'] ?> × <?= $item['Quantity'] ?></span>
                <span>Rs. <?= number_format($item['subtotal']) ?></span>
            </div>
            <?php endforeach; ?>
            <div class="summary-total">
                <span>Total</span>
                <span>Rs. <?= number_format($total) ?></span>
            </div>
            <a href="checkout.php">
                <button class="checkout-btn">Proceed to Checkout →</button>
            </a>
        </div>
    </div>

    <?php else: ?>
    <div class="card empty-cart">
        <div class="icon">🛒</div>
        <p>Your cart is empty!</p>
        <a href="home.php" class="shop-btn">Start Shopping</a>
    </div>
    <?php endif; ?>
</div>

</body>
</html>
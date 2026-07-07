<?php
require '../config/db.php';
session_start();

$id  = $_GET['id'];
$uid = $_SESSION['uid'];

$order = pg_fetch_assoc(pg_query($conn,
    "SELECT o.*, u.\"Uname\", u.\"Uemail\"
     FROM \"OrderTbl\" o
     JOIN \"UserTbl\" u ON o.\"UserId\"=u.\"Uid\"
     WHERE o.\"OrderId\"=$id AND o.\"UserId\"=$uid"));

if (!$order) { echo "Order not found!"; exit(); }

$details = pg_query($conn,
    "SELECT od.*, p.\"ProdName\", p.\"ImagePath\"
     FROM \"OrderDetailsTbl\" od
     JOIN \"ProductTbl\" p ON od.\"ProdId\"=p.\"ProdId\"
     WHERE od.\"OrderId\"=$id");
?>

<div class="detail-info">
    <div class="detail-box"><span>Order ID</span><strong>#<?= str_pad($order['OrderId'], 5, '0', STR_PAD_LEFT) ?></strong></div>
    <div class="detail-box"><span>Status</span><strong><?= $order['Status'] ?></strong></div>
    <div class="detail-box"><span>Date</span><strong><?= date('d M Y, h:i A', strtotime($order['OrderDate'])) ?></strong></div>
    <div class="detail-box"><span>Payment</span><strong>Cash on Delivery</strong></div>
</div>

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
        <?php
        $grand = 0;
        while ($row = pg_fetch_assoc($details)):
            $sub = $row['Price'] * $row['Quantity'];
            $grand += $sub;
        ?>
        <tr>
            <td>
                <?php if ($row['ImagePath']): ?>
                    <img src="../assets/images/<?= $row['ImagePath'] ?>" class="prod-img">
                <?php endif; ?>
                <?= $row['ProdName'] ?>
            </td>
            <td><?= $row['Quantity'] ?></td>
            <td>Rs. <?= number_format($row['Price']) ?></td>
            <td>Rs. <?= number_format($sub) ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<div class="grand-total">
    <span>Total Amount</span>
    <span>Rs. <?= number_format($grand) ?></span>
</div>

<button class="print-btn" onclick="window.print()">🖨️ Print Invoice</button>
<?php
require '../config/db.php';

$id = $_GET['id'];

$order = pg_fetch_assoc(pg_query($conn, 
    "SELECT o.*, u.\"Uname\", u.\"Uemail\" 
     FROM \"OrderTbl\" o 
     JOIN \"UserTbl\" u ON o.\"UserId\" = u.\"Uid\" 
     WHERE o.\"OrderId\"=$id"));

$details = pg_query($conn, 
    "SELECT od.*, p.\"ProdName\", p.\"ImagePath\" 
     FROM \"OrderDetailsTbl\" od 
     JOIN \"ProductTbl\" p ON od.\"ProdId\" = p.\"ProdId\" 
     WHERE od.\"OrderId\"=$id");
?>

<div class="order-info">
    <div><span>Customer</span><strong><?= $order['Uname'] ?></strong></div>
    <div><span>Email</span><strong><?= $order['Uemail'] ?></strong></div>
    <div><span>Order Date</span><strong><?= date('d M Y, h:i A', strtotime($order['OrderDate'])) ?></strong></div>
    <div><span>Status</span><strong><?= $order['Status'] ?></strong></div>
</div>

<table style="width:100%; border-collapse:collapse;">
    <thead>
        <tr style="background:#f8f8f8;">
            <th style="padding:10px; text-align:left; font-size:12px; color:#888;">Product</th>
            <th style="padding:10px; text-align:left; font-size:12px; color:#888;">Qty</th>
            <th style="padding:10px; text-align:left; font-size:12px; color:#888;">Price</th>
            <th style="padding:10px; text-align:left; font-size:12px; color:#888;">Subtotal</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = pg_fetch_assoc($details)): ?>
        <tr style="border-bottom:1px solid #f0f0f0;">
            <td style="padding:10px; font-size:13px; display:flex; align-items:center; gap:10px;">
                <?php if ($row['ImagePath']): ?>
                    <img src="../assets/images/<?= $row['ImagePath'] ?>" style="width:40px; height:40px; object-fit:cover; border-radius:6px;">
                <?php endif; ?>
                <?= $row['ProdName'] ?>
            </td>
            <td style="padding:10px; font-size:13px;"><?= $row['Quantity'] ?></td>
            <td style="padding:10px; font-size:13px;">Rs. <?= number_format($row['Price']) ?></td>
            <td style="padding:10px; font-size:13px;">Rs. <?= number_format($row['Quantity'] * $row['Price']) ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="3" style="padding:12px 10px; font-weight:700; font-size:14px; text-align:right;">Total:</td>
            <td style="padding:12px 10px; font-weight:700; font-size:14px; color:#f57224;">Rs. <?= number_format($order['TotalAmt']) ?></td>
        </tr>
    </tfoot>
</table>
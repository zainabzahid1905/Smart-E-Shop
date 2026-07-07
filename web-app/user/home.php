<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['uid']) || $_SESSION['role'] != 'User') {
    header("Location: ../index.php");
    exit();
}

$categories = pg_query($conn, "SELECT * FROM \"CategoryTbl\" ORDER BY \"CatName\"");
$cat_filter = isset($_GET['cat']) ? $_GET['cat'] : '';
$search     = isset($_GET['search']) ? trim($_GET['search']) : '';

if ($cat_filter && $search) {
    $products = pg_query($conn, "SELECT p.*, c.\"CatName\" FROM \"ProductTbl\" p 
                                  JOIN \"CategoryTbl\" c ON p.\"CatId\"=c.\"Catid\" 
                                  WHERE p.\"CatId\"='$cat_filter' 
                                  AND p.\"ProdName\" ILIKE '%$search%' 
                                  AND p.\"ProdQty\">0");
} elseif ($cat_filter) {
    $products = pg_query($conn, "SELECT p.*, c.\"CatName\" FROM \"ProductTbl\" p 
                                  JOIN \"CategoryTbl\" c ON p.\"CatId\"=c.\"Catid\" 
                                  WHERE p.\"CatId\"='$cat_filter' AND p.\"ProdQty\">0");
} elseif ($search) {
    $products = pg_query($conn, "SELECT p.*, c.\"CatName\" FROM \"ProductTbl\" p 
                                  JOIN \"CategoryTbl\" c ON p.\"CatId\"=c.\"Catid\" 
                                  WHERE p.\"ProdName\" ILIKE '%$search%' AND p.\"ProdQty\">0");
} else {
    $products = pg_query($conn, "SELECT p.*, c.\"CatName\" FROM \"ProductTbl\" p 
                                  JOIN \"CategoryTbl\" c ON p.\"CatId\"=c.\"Catid\" 
                                  WHERE p.\"ProdQty\">0 ORDER BY p.\"ProdId\" DESC");
}

$cart_count = pg_fetch_result(pg_query($conn, 
    "SELECT COUNT(*) FROM \"CartTbl\" WHERE \"UserId\"={$_SESSION['uid']}"), 0, 0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
        <title>Smart E-Shop - Home</title>
   <link rel="stylesheet" href="../assets/css/style.css">
<style>
    body { display: block; }
    .navbar { background: linear-gradient(135deg, #AE3B8B, #1C5789); padding: 0 30px; display: flex; align-items: center; justify-content: space-between; height: 60px; position: sticky; top: 0; z-index: 100; }
    .navbar-logo { color: white; font-size: 22px; font-weight: 700; text-decoration: none; }
    .navbar-right { display: flex; align-items: center; gap: 16px; }
    .navbar-right a { color: white; text-decoration: none; font-size: 14px; }
    .cart-btn { background: white; color: #AE3B8B; padding: 8px 18px; border-radius: 20px; font-weight: 700; font-size: 14px; text-decoration: none; display: flex; align-items: center; gap: 6px; }
    .cart-count { background: #E17888; color: white; border-radius: 50%; width: 20px; height: 20px; font-size: 11px; display: flex; align-items: center; justify-content: center; }
    .hero { background: linear-gradient(135deg, #AE3B8B, #1C5789); padding: 40px 30px; color: white; text-align: center; }
    .hero h1 { font-size: 32px; margin-bottom: 8px; }
    .hero p  { font-size: 15px; opacity: 0.9; margin-bottom: 24px; }
    .search-bar { display: flex; gap: 10px; max-width: 600px; margin: 0 auto; background: white; border-radius: 30px; padding: 6px 6px 6px 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.15); }
    .search-bar input { flex: 1; border: none; outline: none; font-size: 14px; background: transparent; }
    .search-bar button { background: #AE3B8B; color: white; border: none; padding: 10px 24px; border-radius: 24px; font-size: 14px; font-weight: 600; cursor: pointer; }
    .categories-bar { background: white; padding: 14px 30px; display: flex; gap: 10px; overflow-x: auto; box-shadow: 0 2px 6px rgba(0,0,0,0.05); }
    .cat-btn { padding: 8px 18px; border-radius: 20px; font-size: 13px; border: 1.5px solid #ddd; background: white; cursor: pointer; text-decoration: none; color: #555; white-space: nowrap; transition: all 0.2s; }
    .cat-btn:hover, .cat-btn.active { background: #AE3B8B; color: white; border-color: #AE3B8B; }
    .container { padding: 24px 30px; }
    .section-title { font-size: 18px; font-weight: 600; color: #1C5789; margin-bottom: 20px; }
    .products-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 20px; }
    .product-card { background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.06); transition: transform 0.2s, box-shadow 0.2s; }
    .product-card:hover { transform: translateY(-4px); box-shadow: 0 6px 20px rgba(0,0,0,0.1); }
    .product-img { width: 100%; height: 180px; object-fit: cover; }
    .product-img-placeholder { width: 100%; height: 180px; background: #f3e8ff; display: flex; align-items: center; justify-content: center; font-size: 48px; }
    .product-info { padding: 14px; }
    .product-cat  { font-size: 11px; color: #AE3B8B; font-weight: 600; text-transform: uppercase; margin-bottom: 4px; }
    .product-name { font-size: 14px; font-weight: 600; color: #333; margin-bottom: 6px; }
    .product-desc { font-size: 12px; color: #888; margin-bottom: 10px; line-height: 1.4; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; }
    .product-footer { display: flex; justify-content: space-between; align-items: center; }
    .product-price { font-size: 16px; font-weight: 700; color: #AE3B8B; }
    .add-cart-btn { background: linear-gradient(135deg, #AE3B8B, #1C5789); color: white; border: none; padding: 8px 14px; border-radius: 8px; font-size: 12px; font-weight: 600; cursor: pointer; }
    .add-cart-btn:hover { opacity: 0.9; }
    .no-products { text-align: center; padding: 60px; color: #aaa; font-size: 16px; }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
    <a href="home.php" class="navbar-logo">🛍️ Smart E-Shop</a>
    <div class="navbar-right">
        <span class="user-info">Hi, <?= $_SESSION['uname'] ?>!</span>
        <a href="orders.php">My Orders</a>
        <a href="cart.php" class="cart-btn">
            🛒 Cart <span class="cart-count"><?= $cart_count ?></span>
        </a>
        <a href="../logout.php" style="background:rgba(255,255,255,0.2); padding:8px 14px; border-radius:20px;">Logout</a>
    </div>
</nav>

<!-- Hero -->
<div class="hero">
    <h1>Welcome to Smart E-Shop! 🛍️</h1>
    <p>Discover amazing products at great prices</p>
    <form method="GET" action="home.php">
        <div class="search-bar">
            <input type="text" name="search" placeholder="Search products..." value="<?= htmlspecialchars($search) ?>">
            <?php if ($cat_filter): ?>
                <input type="hidden" name="cat" value="<?= $cat_filter ?>">
            <?php endif; ?>
            <button type="submit">Search</button>
        </div>
    </form>
</div>

<!-- Categories -->
<div class="categories-bar">
    <a href="home.php" class="cat-btn <?= !$cat_filter ? 'active' : '' ?>">All</a>
    <?php 
    pg_result_seek($categories, 0);
    while ($cat = pg_fetch_assoc($categories)): ?>
        <a href="home.php?cat=<?= $cat['Catid'] ?><?= $search ? '&search='.$search : '' ?>" 
           class="cat-btn <?= $cat_filter == $cat['Catid'] ? 'active' : '' ?>">
            <?= $cat['CatName'] ?>
        </a>
    <?php endwhile; ?>
</div>

<!-- Products -->
<div class="container">
    <div class="section-title">
        <?= $search ? "Results for \"$search\"" : ($cat_filter ? "Category Products" : "All Products") ?>
        (<?= pg_num_rows($products) ?>)
    </div>

    <?php if (pg_num_rows($products) > 0): ?>
    <div class="products-grid">
        <?php while ($prod = pg_fetch_assoc($products)): ?>
        <div class="product-card">
            <?php if ($prod['ImagePath']): ?>
                <img src="../assets/images/<?= $prod['ImagePath'] ?>" class="product-img">
            <?php else: ?>
                <div class="product-img-placeholder">📦</div>
            <?php endif; ?>
            <div class="product-info">
                <div class="product-cat"><?= $prod['CatName'] ?></div>
                <div class="product-name"><?= $prod['ProdName'] ?></div>
                <div class="product-desc"><?= $prod['ProdDesc'] ?></div>
                <div class="product-footer">
                    <span class="product-price">Rs. <?= number_format($prod['ProdPrice']) ?></span>
                    <form method="POST" action="cart.php">
                        <input type="hidden" name="prod_id" value="<?= $prod['ProdId'] ?>">
                        <button type="submit" name="add_to_cart" class="add-cart-btn">+ Cart</button>
                    </form>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    <?php else: ?>
        <div class="no-products">😕 No products found!</div>
    <?php endif; ?>
</div>

</body>
</html>
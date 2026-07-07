<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'Admin') {
    header("Location: ../index.php");
    exit();
}

$success = "";
$error   = "";

// Add Product
if (isset($_POST['add_prod'])) {
    $name  = trim($_POST['prodname']);
    $qty   = trim($_POST['prodqty']);
    $price = trim($_POST['prodprice']);
    $desc  = trim($_POST['proddesc']);
    $catid = trim($_POST['catid']);

    // Image Upload
    $imagepath = "";
    if ($_FILES['image']['name'] != "") {
        $ext       = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $filename  = time() . '_' . rand(100, 999) . '.' . $ext;
        $uploaddir = "../assets/images/";
        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploaddir . $filename)) {
            $imagepath = $filename;
        } else {
            $error = "Image upload failed!";
        }
    }

    if (!$error) {
        pg_query($conn, "INSERT INTO \"ProductTbl\" (\"ProdName\",\"ProdQty\",\"ProdPrice\",\"ProdDesc\",\"CatId\",\"ImagePath\")
                         VALUES ('$name','$qty','$price','$desc','$catid','$imagepath')");
        $success = "Product added successfully!";
    }
}

// Delete Product
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    pg_query($conn, "DELETE FROM \"ProductTbl\" WHERE \"ProdId\"=$id");
    header("Location: products.php");
    exit();
}

// Edit Product
if (isset($_POST['edit_prod'])) {
    $id    = $_POST['prod_id'];
    $name  = trim($_POST['prodname_edit']);
    $qty   = trim($_POST['prodqty_edit']);
    $price = trim($_POST['prodprice_edit']);
    $desc  = trim($_POST['proddesc_edit']);
    $catid = trim($_POST['catid_edit']);

    // Get old image
    $old = pg_fetch_assoc(pg_query($conn, "SELECT \"ImagePath\" FROM \"ProductTbl\" WHERE \"ProdId\"=$id"));
    $imagepath = $old['ImagePath'];

    // New image uploaded?
    if ($_FILES['image_edit']['name'] != "") {
        $ext      = pathinfo($_FILES['image_edit']['name'], PATHINFO_EXTENSION);
        $filename = time() . '_' . rand(100, 999) . '.' . $ext;
        $uploaddir = "../assets/images/";
        if (move_uploaded_file($_FILES['image_edit']['tmp_name'], $uploaddir . $filename)) {
            $imagepath = $filename;
        }
    }

    pg_query($conn, "UPDATE \"ProductTbl\" SET 
        \"ProdName\"='$name', \"ProdQty\"='$qty', \"ProdPrice\"='$price',
        \"ProdDesc\"='$desc', \"CatId\"='$catid', \"ImagePath\"='$imagepath'
        WHERE \"ProdId\"=$id");
    $success = "Product updated successfully!";
}

$products   = pg_query($conn, "SELECT p.*, c.\"CatName\" FROM \"ProductTbl\" p 
                                JOIN \"CategoryTbl\" c ON p.\"CatId\" = c.\"Catid\" 
                                ORDER BY p.\"ProdId\" DESC");
$categories = pg_query($conn, "SELECT * FROM \"CategoryTbl\" ORDER BY \"CatName\"");
$cats_arr   = [];
$cats_res   = pg_query($conn, "SELECT * FROM \"CategoryTbl\" ORDER BY \"CatName\"");
while ($c = pg_fetch_assoc($cats_res)) $cats_arr[] = $c;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Products - Smart E-Shop</title>
    <link rel="stylesheet" href="../assets/css/style.css">
<style>
    body { display: flex; }
    .modal { width: 560px; }
</style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-logo">🛍️ Smart E-Shop <span>Admin Panel</span></div>
    <div class="sidebar-menu">
        <a href="dashboard.php"><span>📊</span> Dashboard</a>
        <a href="products.php" class="active"><span>📦</span> Products</a>
        <a href="categories.php"><span>🗂️</span> Categories</a>
        <a href="orders.php"><span>🛒</span> Orders</a>
        <a href="customers.php"><span>👥</span> Customers</a>
        <a href="../logout.php"><span>🚪</span> Logout</a>
    </div>
</div>

<div class="main">
    <div class="topbar"><h2>📦 Manage Products</h2></div>

    <!-- Add Product -->
    <div class="card">
        <h3>Add New Product</h3>
        <?php if ($success): ?><div class="success"><?= $success ?></div><?php endif; ?>
        <?php if ($error):   ?><div class="error"><?= $error ?></div><?php endif; ?>
        <form method="POST" enctype="multipart/form-data">
            <div class="form-grid">
                <div class="form-group">
                    <label>Product Name</label>
                    <input type="text" name="prodname" placeholder="Enter product name" required>
                </div>
                <div class="form-group">
                    <label>Category</label>
                    <select name="catid" required>
                        <option value="">-- Select Category --</option>
                        <?php foreach ($cats_arr as $c): ?>
                            <option value="<?= $c['Catid'] ?>"><?= $c['CatName'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Price (Rs.)</label>
                    <input type="number" name="prodprice" placeholder="Enter price" required>
                </div>
                <div class="form-group">
                    <label>Quantity</label>
                    <input type="number" name="prodqty" placeholder="Enter quantity" required>
                </div>
                <div class="form-group full">
                    <label>Description</label>
                    <textarea name="proddesc" rows="3" placeholder="Enter product description" required></textarea>
                </div>
                <div class="form-group full">
                    <label>Product Image</label>
                    <input type="file" name="image" accept="image/*">
                </div>
            </div>
            <button type="submit" name="add_prod" class="btn">+ Add Product</button>
        </form>
    </div>

    <!-- Products Table -->
    <div class="card">
        <h3>All Products (<?= pg_num_rows($products) ?>)</h3>
        <table>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = pg_fetch_assoc($products)): ?>
                <tr>
                    <td>
                        <?php if ($row['ImagePath']): ?>
                            <img src="../assets/images/<?= $row['ImagePath'] ?>" class="prod-img">
                        <?php else: ?>
                            <div class="no-img">📦</div>
                        <?php endif; ?>
                    </td>
                    <td><?= $row['ProdName'] ?></td>
                    <td><?= $row['CatName'] ?></td>
                    <td>Rs. <?= number_format($row['ProdPrice']) ?></td>
                    <td><?= $row['ProdQty'] ?></td>
                    <td style="display:flex; gap:8px;">
                        <button class="btn-edit" onclick="openEdit(
                            <?= $row['ProdId'] ?>,
                            '<?= addslashes($row['ProdName']) ?>',
                            '<?= $row['ProdQty'] ?>',
                            '<?= $row['ProdPrice'] ?>',
                            '<?= addslashes($row['ProdDesc']) ?>',
                            '<?= $row['CatId'] ?>'
                        )">✏️ Edit</button>
                        <a href="products.php?delete=<?= $row['ProdId'] ?>" class="btn-danger"
                           onclick="return confirm('Delete this product?')">🗑️ Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal-bg" id="editModal">
    <div class="modal">
        <button class="modal-close" onclick="closeEdit()">✕</button>
        <h3>✏️ Edit Product</h3>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="prod_id" id="edit_prod_id">
            <div class="form-grid">
                <div class="form-group">
                    <label>Product Name</label>
                    <input type="text" name="prodname_edit" id="edit_name" required>
                </div>
                <div class="form-group">
                    <label>Category</label>
                    <select name="catid_edit" id="edit_catid" required>
                        <?php foreach ($cats_arr as $c): ?>
                            <option value="<?= $c['Catid'] ?>"><?= $c['CatName'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Price (Rs.)</label>
                    <input type="number" name="prodprice_edit" id="edit_price" required>
                </div>
                <div class="form-group">
                    <label>Quantity</label>
                    <input type="number" name="prodqty_edit" id="edit_qty" required>
                </div>
                <div class="form-group full">
                    <label>Description</label>
                    <textarea name="proddesc_edit" id="edit_desc" rows="3"></textarea>
                </div>
                <div class="form-group full">
                    <label>New Image (optional)</label>
                    <input type="file" name="image_edit" accept="image/*">
                </div>
            </div>
            <button type="submit" name="edit_prod" class="btn">💾 Save Changes</button>
        </form>
    </div>
</div>

<script>
function openEdit(id, name, qty, price, desc, catid) {
    document.getElementById('edit_prod_id').value = id;
    document.getElementById('edit_name').value    = name;
    document.getElementById('edit_qty').value     = qty;
    document.getElementById('edit_price').value   = price;
    document.getElementById('edit_desc').value    = desc;
    document.getElementById('edit_catid').value   = catid;
    document.getElementById('editModal').classList.add('show');
}
function closeEdit() {
    document.getElementById('editModal').classList.remove('show');
}
</script>

</body>
</html>
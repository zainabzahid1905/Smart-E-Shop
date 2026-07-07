<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'Admin') {
    header("Location: ../index.php");
    exit();
}

$success = "";
$error   = "";

// Add Category
if (isset($_POST['add_cat'])) {
    $catname = trim($_POST['catname']);
    $check   = pg_query($conn, "SELECT * FROM \"CategoryTbl\" WHERE \"CatName\"='$catname'");
    if (pg_num_rows($check) > 0) {
        $error = "Category already exists!";
    } else {
        pg_query($conn, "INSERT INTO \"CategoryTbl\" (\"CatName\") VALUES ('$catname')");
        $success = "Category added successfully!";
    }
}

// Delete Category
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    pg_query($conn, "DELETE FROM \"CategoryTbl\" WHERE \"Catid\"=$id");
    header("Location: categories.php");
    exit();
}

// Edit Category
if (isset($_POST['edit_cat'])) {
    $id      = $_POST['cat_id'];
    $catname = trim($_POST['catname_edit']);
    pg_query($conn, "UPDATE \"CategoryTbl\" SET \"CatName\"='$catname' WHERE \"Catid\"=$id");
    $success = "Category updated successfully!";
}

$categories = pg_query($conn, "SELECT * FROM \"CategoryTbl\" ORDER BY \"Catid\"");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Categories - Smart E-Shop</title>
    <link rel="stylesheet" href="../assets/css/style.css">
<style>
    body { display: flex; }
    .edit-form { display: none; margin-top: 8px; }
    .edit-form.show { display: flex; gap: 10px; margin-top: 8px; }
    .edit-form input { flex: 1; padding: 8px 12px; border: 1.5px solid #ddd; border-radius: 6px; font-size: 13px; outline: none; }
    .edit-form input:focus { border-color: #AE3B8B; }
</style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-logo">🛍️ Smart E-Shop <span>Admin Panel</span></div>
    <div class="sidebar-menu">
        <a href="dashboard.php"><span>📊</span> Dashboard</a>
        <a href="products.php"><span>📦</span> Products</a>
        <a href="categories.php" class="active"><span>🗂️</span> Categories</a>
        <a href="orders.php"><span>🛒</span> Orders</a>
        <a href="customers.php"><span>👥</span> Customers</a>
        <a href="../logout.php"><span>🚪</span> Logout</a>
    </div>
</div>

<div class="main">
    <div class="topbar"><h2>🗂️ Manage Categories</h2></div>

    <!-- Add Category -->
    <div class="card">
        <h3>Add New Category</h3>
        <?php if ($success): ?><div class="success"><?= $success ?></div><?php endif; ?>
        <?php if ($error):   ?><div class="error"><?= $error ?></div><?php endif; ?>
        <form method="POST">
            <div class="form-row">
                <input type="text" name="catname" placeholder="Enter category name" required>
                <button type="submit" name="add_cat" class="btn">+ Add Category</button>
            </div>
        </form>
    </div>

    <!-- Categories Table -->
    <div class="card">
        <h3>All Categories (<?= pg_num_rows($categories) ?>)</h3>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Category Name</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = pg_fetch_assoc($categories)): ?>
                <tr>
                    <td><?= $row['Catid'] ?></td>
                    <td>
                        <span id="cat-name-<?= $row['Catid'] ?>"><?= $row['CatName'] ?></span>
                        <form method="POST" class="edit-form" id="edit-form-<?= $row['Catid'] ?>">
                            <input type="hidden" name="cat_id" value="<?= $row['Catid'] ?>">
                            <input type="text" name="catname_edit" value="<?= $row['CatName'] ?>">
                            <button type="submit" name="edit_cat" class="btn" style="padding:8px 14px; font-size:13px;">Save</button>
                            <button type="button" onclick="toggleEdit(<?= $row['Catid'] ?>)" style="padding:8px 14px; background:#aaa; color:white; border:none; border-radius:6px; cursor:pointer; font-size:13px;">Cancel</button>
                        </form>
                    </td>
                    <td style="display:flex; gap:8px; align-items:center;">
                        <button class="btn-edit" onclick="toggleEdit(<?= $row['Catid'] ?>)">✏️ Edit</button>
                        <a href="categories.php?delete=<?= $row['Catid'] ?>" class="btn-danger"
                           onclick="return confirm('Delete this category?')">🗑️ Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function toggleEdit(id) {
    const form = document.getElementById('edit-form-' + id);
    const name = document.getElementById('cat-name-' + id);
    form.classList.toggle('show');
    name.style.display = form.classList.contains('show') ? 'none' : 'inline';
}
</script>

</body>
</html>
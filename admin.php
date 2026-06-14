<?php
$pageTitle = 'Admin Panel';
require_once 'includes/auth.php';
requireAdmin();
require_once 'includes/header.php';

$pdo = getDB();
$msg = '';
$msgType = '';

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM products WHERE id = ?")->execute([$id]);
    $msg = 'Product deleted successfully.';
    $msgType = 'success';
}

// Handle add
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add') {
    $name = trim($_POST['name'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $image = trim($_POST['image'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $era = trim($_POST['era'] ?? '');
    $stock = intval($_POST['stock'] ?? 10);
    $featured = isset($_POST['featured']) ? 1 : 0;

    if ($name && $price > 0) {
        $stmt = $pdo->prepare("INSERT INTO products (name, description, price, image, category, era, stock, featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $desc, $price, $image, $category, $era, $stock, $featured]);
        $msg = 'Product added successfully!';
        $msgType = 'success';
    } else {
        $msg = 'Name and price are required.';
        $msgType = 'error';
    }
}

// Handle edit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'edit') {
    $id = (int)($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $image = trim($_POST['image'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $era = trim($_POST['era'] ?? '');
    $stock = intval($_POST['stock'] ?? 10);
    $featured = isset($_POST['featured']) ? 1 : 0;

    if ($id && $name && $price > 0) {
        $stmt = $pdo->prepare("UPDATE products SET name=?, description=?, price=?, image=?, category=?, era=?, stock=?, featured=? WHERE id=?");
        $stmt->execute([$name, $desc, $price, $image, $category, $era, $stock, $featured, $id]);
        $msg = 'Product updated successfully!';
        $msgType = 'success';
    }
}

$products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
$orders = $pdo->query("SELECT * FROM orders ORDER BY id DESC LIMIT 10")->fetchAll();
$totalProducts = count($products);
$totalOrders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalRevenue = $pdo->query("SELECT COALESCE(SUM(total),0) FROM orders")->fetchColumn();
?>
<section class="page-header">
    <div class="container">
        <div class="ornament-line"><span>⚜</span></div>
        <h1>Admin Dashboard</h1>
        <p>Manage your Heritage Footwear inventory</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if ($msg): ?>
        <div class="alert alert-<?= $msgType ?>"><?= htmlspecialchars($msg) ?></div>
        <?php endif; ?>

        <!-- Stats -->
        <div class="admin-stats">
            <div class="stat-card">
                <span class="stat-number"><?= $totalProducts ?></span>
                <span class="stat-label">Products</span>
            </div>
            <div class="stat-card">
                <span class="stat-number"><?= $totalOrders ?></span>
                <span class="stat-label">Orders</span>
            </div>
            <div class="stat-card">
                <span class="stat-number"><?= CURRENCY ?><?= number_format($totalRevenue, 2) ?></span>
                <span class="stat-label">Revenue</span>
            </div>
        </div>

        <!-- Add Product Form -->
        <div class="admin-section">
            <h2 class="admin-title">Add New Product</h2>
            <form method="POST" class="admin-form" id="add-product-form">
                <input type="hidden" name="action" value="add">
                <div class="admin-form-grid">
                    <div class="form-group">
                        <label for="p-name">Product Name</label>
                        <input type="text" id="p-name" name="name" required placeholder="e.g. Victorian Oxford">
                    </div>
                    <div class="form-group">
                        <label for="p-price">Price ($)</label>
                        <input type="number" id="p-price" name="price" step="0.01" min="0" required placeholder="0.00">
                    </div>
                    <div class="form-group">
                        <label for="p-category">Category</label>
                        <input type="text" id="p-category" name="category" placeholder="e.g. Oxford, Boot, Loafer">
                    </div>
                    <div class="form-group">
                        <label for="p-era">Era</label>
                        <input type="text" id="p-era" name="era" placeholder="e.g. 1920s">
                    </div>
                    <div class="form-group">
                        <label for="p-stock">Stock</label>
                        <input type="number" id="p-stock" name="stock" value="10" min="0">
                    </div>
                    <div class="form-group">
                        <label for="p-featured" class="checkbox-label">
                            <input type="checkbox" id="p-featured" name="featured"> Featured Product
                        </label>
                    </div>
                    <div class="form-group form-group-full">
                        <label for="p-image">Image URL</label>
                        <input type="text" id="p-image" name="image" placeholder="https://images.unsplash.com/...">
                    </div>
                    <div class="form-group form-group-full">
                        <label for="p-desc">Description</label>
                        <textarea id="p-desc" name="description" rows="3" placeholder="Product description..."></textarea>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Add Product</button>
            </form>
        </div>

        <!-- Product List -->
        <div class="admin-section">
            <h2 class="admin-title">All Products (<?= $totalProducts ?>)</h2>
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Era</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Featured</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $p): ?>
                        <tr>
                            <td><img src="<?= htmlspecialchars(productImage($p['image'])) ?>" alt="" class="admin-thumb"></td>
                            <td><strong><?= htmlspecialchars($p['name']) ?></strong></td>
                            <td><?= htmlspecialchars($p['category']) ?></td>
                            <td><?= htmlspecialchars($p['era']) ?></td>
                            <td><?= CURRENCY ?><?= number_format($p['price'], 2) ?></td>
                            <td><?= $p['stock'] ?></td>
                            <td><?= $p['featured'] ? '★' : '—' ?></td>
                            <td class="admin-actions">
                                <a href="product.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline" target="_blank">View</a>
                                <a href="admin.php?delete=<?= $p['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this product?')">Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Orders -->
        <?php if (!empty($orders)): ?>
        <div class="admin-section">
            <h2 class="admin-title">Recent Orders</h2>
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Customer</th>
                            <th>Email</th>
                            <th>Total</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $o): ?>
                        <tr>
                            <td>#<?= str_pad($o['id'], 5, '0', STR_PAD_LEFT) ?></td>
                            <td><?= htmlspecialchars($o['customer_name']) ?></td>
                            <td><?= htmlspecialchars($o['email']) ?></td>
                            <td><?= CURRENCY ?><?= number_format($o['total'], 2) ?></td>
                            <td><?= $o['created_at'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

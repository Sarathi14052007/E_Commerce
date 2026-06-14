<?php
$pageTitle = 'Collection';
require_once 'includes/header.php';

$pdo = getDB();
$category = $_GET['category'] ?? '';
$era = $_GET['era'] ?? '';
$search = trim($_GET['q'] ?? '');

$sql = "SELECT * FROM products WHERE 1=1";
$params = [];

if ($category) {
    $sql .= " AND category = ?";
    $params[] = $category;
}
if ($era) {
    $sql .= " AND era = ?";
    $params[] = $era;
}
if ($search) {
    $sql .= " AND (name LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
$sql .= " ORDER BY name";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

$categories = $pdo->query("SELECT DISTINCT category FROM products ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);
$eras = $pdo->query("SELECT DISTINCT era FROM products ORDER BY era")->fetchAll(PDO::FETCH_COLUMN);
?>
<section class="page-header">
    <div class="container">
        <span class="section-eyebrow">Our Catalogue</span>
        <h1>The Collection</h1>
        <p><?= count($products) ?> pair<?= count($products) !== 1 ? 's' : '' ?> of vintage excellence</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="shop-layout">
            <aside class="filters">
                <h3>Filter</h3>
                <form method="GET" action="products.php" id="filter-form">
                    <div class="filter-group">
                        <label for="q">Search</label>
                        <input type="text" id="q" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Search shoes...">
                    </div>
                    <div class="filter-group">
                        <label for="category">Category</label>
                        <select id="category" name="category">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $cat): ?>
                            <option value="<?= htmlspecialchars($cat) ?>" <?= $category === $cat ? 'selected' : '' ?>><?= htmlspecialchars($cat) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label for="era">Era</label>
                        <select id="era" name="era">
                            <option value="">All Eras</option>
                            <?php foreach ($eras as $e): ?>
                            <option value="<?= htmlspecialchars($e) ?>" <?= $era === $e ? 'selected' : '' ?>><?= htmlspecialchars($e) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Apply Filters</button>
                    <?php if ($category || $era || $search): ?>
                    <a href="products.php" class="btn btn-outline btn-block">Clear Filters</a>
                    <?php endif; ?>
                </form>
            </aside>

            <div class="shop-products">
                <?php if (empty($products)): ?>
                <div class="empty-state">
                    <p>No shoes found matching your criteria.</p>
                    <a href="products.php" class="btn btn-outline">View All</a>
                </div>
                <?php else: ?>
                <div class="product-grid">
                    <?php foreach ($products as $product): ?>
                    <article class="product-card">
                        <a href="product.php?id=<?= $product['id'] ?>" class="product-image">
                            <img src="<?= htmlspecialchars(productImage($product['image'])) ?>" alt="<?= htmlspecialchars($product['name']) ?>" loading="lazy">
                            <span class="product-era"><?= htmlspecialchars($product['era']) ?></span>
                        </a>
                        <div class="product-info">
                            <span class="product-category"><?= htmlspecialchars($product['category']) ?></span>
                            <h3><a href="product.php?id=<?= $product['id'] ?>"><?= htmlspecialchars($product['name']) ?></a></h3>
                            <div class="product-footer">
                                <span class="product-price"><?= CURRENCY ?><?= number_format($product['price'], 2) ?></span>
                                <button class="btn btn-sm add-to-cart" data-id="<?= $product['id'] ?>">Add to Cart</button>
                            </div>
                        </div>
                    </article>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

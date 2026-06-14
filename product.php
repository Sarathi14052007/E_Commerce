<?php
require_once 'includes/header.php';

$id = (int)($_GET['id'] ?? 0);
$pdo = getDB();
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: products.php');
    exit;
}

$pageTitle = $product['name'];

$related = $pdo->prepare("SELECT * FROM products WHERE category = ? AND id != ? LIMIT 3");
$related->execute([$product['category'], $id]);
$relatedProducts = $related->fetchAll();
?>
<section class="product-detail">
    <div class="container">
        <nav class="breadcrumb">
            <a href="index.php">Home</a> / <a href="products.php">Collection</a> / <?= htmlspecialchars($product['name']) ?>
        </nav>
        <div class="product-detail-grid">
            <div class="product-detail-image">
                <img src="<?= htmlspecialchars(productImage($product['image'])) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                <span class="product-era"><?= htmlspecialchars($product['era']) ?></span>
            </div>
            <div class="product-detail-info">
                <span class="product-category"><?= htmlspecialchars($product['category']) ?></span>
                <h1><?= htmlspecialchars($product['name']) ?></h1>
                <p class="product-detail-price"><?= CURRENCY ?><?= number_format($product['price'], 2) ?></p>
                <p class="product-detail-desc"><?= htmlspecialchars($product['description']) ?></p>
                <div class="product-meta">
                    <div class="meta-item"><strong>Era:</strong> <?= htmlspecialchars($product['era']) ?></div>
                    <div class="meta-item"><strong>Category:</strong> <?= htmlspecialchars($product['category']) ?></div>
                    <div class="meta-item"><strong>Availability:</strong>
                        <?php if ($product['stock'] > 0): ?>
                        <span class="in-stock"><?= $product['stock'] ?> in stock</span>
                        <?php else: ?>
                        <span class="out-of-stock">Sold Out</span>
                        <?php endif; ?>
                    </div>
                </div>
                <?php if ($product['stock'] > 0): ?>
                <div class="add-to-cart-form">
                    <div class="quantity-selector">
                        <button type="button" class="qty-btn" data-action="decrease">−</button>
                        <input type="number" id="quantity" value="1" min="1" max="<?= $product['stock'] ?>">
                        <button type="button" class="qty-btn" data-action="increase">+</button>
                    </div>
                    <button class="btn btn-primary add-to-cart-detail" data-id="<?= $product['id'] ?>">Add to Cart</button>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($relatedProducts)): ?>
<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <h2>You May Also Like</h2>
        </div>
        <div class="product-grid">
            <?php foreach ($relatedProducts as $rp): ?>
            <article class="product-card">
                <a href="product.php?id=<?= $rp['id'] ?>" class="product-image">
                    <img src="<?= htmlspecialchars(productImage($rp['image'])) ?>" alt="<?= htmlspecialchars($rp['name']) ?>" loading="lazy">
                    <span class="product-era"><?= htmlspecialchars($rp['era']) ?></span>
                </a>
                <div class="product-info">
                    <span class="product-category"><?= htmlspecialchars($rp['category']) ?></span>
                    <h3><a href="product.php?id=<?= $rp['id'] ?>"><?= htmlspecialchars($rp['name']) ?></a></h3>
                    <div class="product-footer">
                        <span class="product-price"><?= CURRENCY ?><?= number_format($rp['price'], 2) ?></span>
                        <button class="btn btn-sm add-to-cart" data-id="<?= $rp['id'] ?>">Add to Cart</button>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>

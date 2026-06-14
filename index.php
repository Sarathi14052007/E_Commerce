<?php
$pageTitle = 'Home';
require_once 'includes/header.php';

$pdo = getDB();
$featured = $pdo->query("SELECT * FROM products WHERE featured = 1 ORDER BY id LIMIT 6")->fetchAll();
?>
<section class="hero" style="background-image: url('https://images.unsplash.com/photo-1558618666-fcd25c85f82e?w=1600&h=900&fit=crop');">
    <div class="hero-overlay"></div>
    <div class="container hero-content">
        <div class="hero-ornament">— ⚜ —</div>
        <span class="hero-eyebrow">Est. 1924</span>
        <h1>Walk Through<br><em>History</em></h1>
        <p>Discover hand-selected vintage footwear from the golden eras of craftsmanship. Each pair tells a story.</p>
        <a href="products.php" class="btn btn-primary">Explore Collection</a>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header">
            <div class="ornament-line"><span>⚜</span></div>
            <span class="section-eyebrow">Curated Selection</span>
            <h2>Featured Collection</h2>
            <p>Our most sought-after vintage pieces, restored and ready for their next chapter.</p>
        </div>
        <div class="product-grid">
            <?php foreach ($featured as $product): ?>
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
        <div class="section-cta">
            <a href="products.php" class="btn btn-outline">View All Shoes</a>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <div class="ornament-line"><span>⚜</span></div>
            <h2>Why Heritage</h2>
        </div>
        <div class="features-grid">
            <div class="feature">
                <div class="feature-icon-wrap">
                    <img src="https://images.unsplash.com/photo-1507679799987-c73779587ccf?w=400&h=400&fit=crop" alt="Authentic Vintage" class="feature-img">
                </div>
                <h3>Authentic Vintage</h3>
                <p>Every pair is carefully sourced and authenticated from private collections worldwide.</p>
            </div>
            <div class="feature">
                <div class="feature-icon-wrap">
                    <img src="https://images.unsplash.com/photo-1585123388867-3bfe6a2b3e63?w=400&h=400&fit=crop" alt="Expert Restoration" class="feature-img">
                </div>
                <h3>Expert Restoration</h3>
                <p>Our cobblers restore each shoe to wearable condition while preserving its character.</p>
            </div>
            <div class="feature">
                <div class="feature-icon-wrap">
                    <img src="https://images.unsplash.com/photo-1566576912321-d58ddd7a6088?w=400&h=400&fit=crop" alt="Worldwide Shipping" class="feature-img">
                </div>
                <h3>Worldwide Shipping</h3>
                <p>Carefully packaged and insured delivery to your doorstep, anywhere in the world.</p>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

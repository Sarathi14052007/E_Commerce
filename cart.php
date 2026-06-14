<?php
$pageTitle = 'Shopping Cart';
require_once 'includes/header.php';

$cart = getCart();
$checkoutUrl = isLoggedIn() ? 'checkout.php' : 'login.php?redirect=checkout.php';
?>
<section class="page-header">
    <div class="container">
        <h1>Shopping Cart</h1>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if (empty($cart)): ?>
        <div class="empty-state">
            <p>Your cart is empty.</p>
            <a href="products.php" class="btn btn-primary">Browse Collection</a>
        </div>
        <?php else: ?>
        <div class="cart-table-wrap">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart as $item): ?>
                    <tr data-id="<?= $item['id'] ?>">
                        <td class="cart-product">
                            <img src="<?= htmlspecialchars(productImage($item['image'])) ?>" alt="">
                            <span><?= htmlspecialchars($item['name']) ?></span>
                        </td>
                        <td><?= CURRENCY ?><?= number_format($item['price'], 2) ?></td>
                        <td>
                            <div class="quantity-selector quantity-selector-sm">
                                <button type="button" class="qty-btn cart-qty" data-action="decrease">−</button>
                                <input type="number" class="cart-quantity" value="<?= $item['quantity'] ?>" min="1">
                                <button type="button" class="qty-btn cart-qty" data-action="increase">+</button>
                            </div>
                        </td>
                        <td class="cart-subtotal"><?= CURRENCY ?><?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                        <td><button class="btn-remove cart-remove" data-id="<?= $item['id'] ?>" title="Remove">&times;</button></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="cart-summary">
            <div class="cart-total">
                <span>Total</span>
                <strong id="cart-total"><?= CURRENCY ?><?= number_format(getCartTotal(), 2) ?></strong>
            </div>
            <div class="cart-actions">
                <a href="products.php" class="btn btn-outline">Continue Shopping</a>
                <a href="<?= htmlspecialchars($checkoutUrl) ?>" class="btn btn-primary">Proceed to Checkout</a>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

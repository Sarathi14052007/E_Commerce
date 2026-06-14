<?php
$pageTitle = 'Checkout';
require_once 'includes/db.php';
require_once 'includes/cart.php';
require_once 'includes/auth.php';
initCart();
initAuth();

if (!isLoggedIn()) {
    $_SESSION['redirect_after_login'] = 'checkout.php';
    header('Location: login.php?redirect=checkout.php');
    exit;
}

require_once 'includes/header.php';

$cart = getCart();
if (empty($cart)) {
    header('Location: cart.php');
    exit;
}

$success = false;
$orderId = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if (!$name || !$email || !$address) {
        $error = 'Please fill in all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        $pdo = getDB();
        try {
            $pdo->beginTransaction();

            $total = getCartTotal();
            $stmt = $pdo->prepare("INSERT INTO orders (customer_name, email, address, total) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $address, $total]);
            $orderId = $pdo->lastInsertId();

            $itemStmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stockStmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?");

            foreach ($cart as $item) {
                $itemStmt->execute([$orderId, $item['id'], $item['quantity'], $item['price']]);
                $stockStmt->execute([$item['quantity'], $item['id'], $item['quantity']]);
                if ($stockStmt->rowCount() === 0) {
                    throw new Exception('Insufficient stock for ' . $item['name']);
                }
            }

            $pdo->commit();
            clearCart();
            $success = true;
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = 'Order could not be placed. Please try again.';
        }
    }
}
?>
<section class="page-header">
    <div class="container">
        <h1>Checkout</h1>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if ($success): ?>
        <div class="order-success">
            <span class="success-icon">✦</span>
            <h2>Thank You!</h2>
            <p>Your order <strong>#<?= str_pad($orderId, 5, '0', STR_PAD_LEFT) ?></strong> has been placed successfully.</p>
            <p>We'll send a confirmation to your email shortly.</p>
            <a href="products.php" class="btn btn-primary">Continue Shopping</a>
        </div>
        <?php else: ?>
        <div class="checkout-layout">
            <form method="POST" class="checkout-form" id="checkout-form">
                <?php if ($error): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                <h2>Shipping Details</h2>
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" required value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="address">Shipping Address</label>
                    <textarea id="address" name="address" rows="3" required><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Place Order — <?= CURRENCY ?><?= number_format(getCartTotal(), 2) ?></button>
            </form>
            <div class="checkout-summary">
                <h2>Order Summary</h2>
                <?php foreach ($cart as $item): ?>
                <div class="checkout-item">
                    <span><?= htmlspecialchars($item['name']) ?> × <?= $item['quantity'] ?></span>
                    <span><?= CURRENCY ?><?= number_format($item['price'] * $item['quantity'], 2) ?></span>
                </div>
                <?php endforeach; ?>
                <div class="checkout-total">
                    <span>Total</span>
                    <strong><?= CURRENCY ?><?= number_format(getCartTotal(), 2) ?></strong>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

<?php
function initCart(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
}

function getCart(): array {
    initCart();
    return $_SESSION['cart'];
}

function getCartCount(): int {
    $cart = getCart();
    return array_sum(array_column($cart, 'quantity'));
}

function addToCart(int $productId, int $quantity = 1): bool {
    initCart();
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT id, name, price, stock, image FROM products WHERE id = ?");
    $stmt->execute([$productId]);
    $product = $stmt->fetch();
    if (!$product) return false;

    $current = $_SESSION['cart'][$productId]['quantity'] ?? 0;
    if ($current + $quantity > $product['stock']) return false;

    if (isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId]['quantity'] += $quantity;
    } else {
        $_SESSION['cart'][$productId] = [
            'id' => $product['id'],
            'name' => $product['name'],
            'price' => $product['price'],
            'image' => $product['image'],
            'quantity' => $quantity,
        ];
    }
    return true;
}

function updateCartItem(int $productId, int $quantity): bool {
    initCart();
    if ($quantity <= 0) {
        unset($_SESSION['cart'][$productId]);
        return true;
    }
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT stock FROM products WHERE id = ?");
    $stmt->execute([$productId]);
    $product = $stmt->fetch();
    if (!$product || $quantity > $product['stock']) return false;

    if (isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId]['quantity'] = $quantity;
        return true;
    }
    return false;
}

function removeFromCart(int $productId): void {
    initCart();
    unset($_SESSION['cart'][$productId]);
}

function clearCart(): void {
    initCart();
    $_SESSION['cart'] = [];
}

function getCartTotal(): float {
    $total = 0;
    foreach (getCart() as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    return $total;
}

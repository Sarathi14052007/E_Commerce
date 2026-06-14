<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/cart.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$response = ['success' => false, 'message' => 'Invalid action'];

switch ($action) {
    case 'add':
        $id = (int)($_POST['id'] ?? 0);
        $qty = max(1, (int)($_POST['quantity'] ?? 1));
        if (addToCart($id, $qty)) {
            $response = ['success' => true, 'count' => getCartCount(), 'message' => 'Added to cart'];
        } else {
            $response = ['success' => false, 'message' => 'Could not add to cart'];
        }
        break;

    case 'update':
        $id = (int)($_POST['id'] ?? 0);
        $qty = (int)($_POST['quantity'] ?? 0);
        if (updateCartItem($id, $qty)) {
            $response = [
                'success' => true,
                'count' => getCartCount(),
                'total' => number_format(getCartTotal(), 2),
                'message' => 'Cart updated',
            ];
        } else {
            $response = ['success' => false, 'message' => 'Could not update cart'];
        }
        break;

    case 'remove':
        $id = (int)($_POST['id'] ?? 0);
        removeFromCart($id);
        $response = [
            'success' => true,
            'count' => getCartCount(),
            'total' => number_format(getCartTotal(), 2),
            'message' => 'Item removed',
        ];
        break;

    case 'count':
        $response = ['success' => true, 'count' => getCartCount()];
        break;
}

echo json_encode($response);

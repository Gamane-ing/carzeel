<?php
require_once __DIR__ . '/config.php';

function getProducts($pdo) {
    $stmt = $pdo->query('SELECT * FROM products ORDER BY created_at DESC');
    return $stmt->fetchAll();
}

function getProductById($pdo, $id) {
    $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function getUserByEmail($pdo, $email) {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([$email]);
    return $stmt->fetch();
}

function addToCart($productId, $quantity = 1) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    if (isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId] += $quantity;
    } else {
        $_SESSION['cart'][$productId] = $quantity;
    }
}

function cartItems($pdo) {
    $items = [];
    $total = 0;
    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $productId => $qty) {
            $product = getProductById($pdo, $productId);
            if ($product) {
                $product['quantity'] = $qty;
                $product['subtotal'] = $product['price'] * $qty;
                $total += $product['subtotal'];
                $items[] = $product;
            }
        }
    }
    return ['items' => $items, 'total' => $total];
}

function clearCart() {
    unset($_SESSION['cart']);
}

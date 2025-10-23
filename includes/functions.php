<?php
if (session_status() == PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/db.php';

function getProducts() {
    global $mysqli;
    $res = $mysqli->query("SELECT * FROM products ORDER BY id DESC");
    return $res->fetch_all(MYSQLI_ASSOC);
}

function getProduct($id) {
    global $mysqli;
    $stmt = $mysqli->prepare("SELECT * FROM products WHERE id=?");
    $stmt->bind_param('i',$id);
    $stmt->execute();
    $res = $stmt->get_result();
    return $res->fetch_assoc();
}

function addToCart($productId, $qty=1) {
    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    if (isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId] += $qty;
    } else {
        $_SESSION['cart'][$productId] = $qty;
    }
}

function removeFromCart($productId) {
    if (isset($_SESSION['cart'][$productId])) {
        unset($_SESSION['cart'][$productId]);
    }
}

function cartItems() {
    return isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
}

function cartTotal() {
    $total = 0;
    foreach (cartItems() as $pid => $qty) {
        $p = getProduct($pid);
        if ($p) $total += $p['price'] * $qty;
    }
    return $total;
}

function isAdminLogged() {
    return isset($_SESSION['admin_logged']) && $_SESSION['admin_logged'] === true;
}

function requireAdmin() {
    if (!isAdminLogged()) {
        header('Location: /mi_tortuga_final/admin/login.php');
        exit;
    }
}
?>
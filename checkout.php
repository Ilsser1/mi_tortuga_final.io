<?php
require_once __DIR__ . '/includes/header.php';
if (!isset($_SESSION)) session_start();
require_once __DIR__ . '/includes/functions.php';
if (!isset($_SESSION['user_id'])) {
   echo '<div class="alert alert-warning">Debes iniciar sesión para realizar el pago.</div>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}
$items = cartItems();
if (empty($items)) {
    echo '<div class="alert alert-info">No hay productos en el carrito.</div>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    global $mysqli;
    $total = cartTotal();
    $stmt = $mysqli->prepare("INSERT INTO orders (user_id, total, created_at) VALUES (?, ?, NOW())");
    $stmt->bind_param('id', $_SESSION['user_id'], $total);
    $stmt->execute();
    $order_id = $stmt->insert_id;
    foreach ($items as $pid => $qty) {
        $p = getProduct($pid);
        $stmt2 = $mysqli->prepare("INSERT INTO order_items (order_id, product_id, qty, price) VALUES (?, ?, ?, ?)");
        $stmt2->bind_param('iiid', $order_id, $pid, $qty, $p['price']);
        $stmt2->execute();
    }
    unset($_SESSION['cart']);
    echo '<div class="alert alert-success">Orden creada correctamente. ID: ' . $order_id . '</div>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}
?>
<h1>Checkout</h1>
<form method="post">
  <div class="mb-3"><label>Dirección</label><input class="form-control" name="address" required></div>
  <div class="mb-3"><label>Método de pago</label>
    <select name="method" class="form-control">
      <option>Transferencia</option>
      <option>Tarjeta (simulada)</option>
      <option>Pago contra entrega</option>
    </select>
  </div>
  <button class="btn btn-success">Confirmar pago</button>
</form>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
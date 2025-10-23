<?php
require_once __DIR__ . '/includes/header.php';
$items = cartItems();
?>
<h1>Carrito</h1>
<?php if(empty($items)): ?>
  <div class="alert alert-info">Tu carrito está vacío.</div>
<?php else: ?>
  <table class="table">
    <thead><tr><th>Producto</th><th>Cantidad</th><th>Precio</th><th>Subtotal</th><th></th></tr></thead>
    <tbody>
    <?php foreach($items as $pid => $qty): $p = getProduct($pid); ?>
      <tr>
        <td><?php echo htmlspecialchars($p['name']); ?></td>
        <td><?php echo $qty; ?></td>
        <td>$<?php echo number_format($p['price'],2); ?></td>
        <td>$<?php echo number_format($p['price']*$qty,2); ?></td>
        <td>
          <form method="post">
            <input type="hidden" name="remove" value="<?php echo $pid; ?>">
            <button class="btn btn-sm btn-danger">Eliminar</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <div class="d-flex justify-content-between">
    <h4>Total: $<?php echo number_format(cartTotal(),2); ?></h4>
    <a href="/mi_tortuga_final/checkout.php" class="btn btn-primary">Ir a pagar</a>
  </div>
<?php endif; ?>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove'])) {
    removeFromCart(intval($_POST['remove']));
    header('Location: /mi_tortuga_final/cart.php');
    exit;
}
require_once __DIR__ . '/includes/footer.php';
?>
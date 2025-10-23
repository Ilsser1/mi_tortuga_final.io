<?php
require_once __DIR__ . '/includes/header.php';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$p = getProduct($id);
if (!$p) {
    echo '<div class="alert alert-warning">Producto no encontrado.</div>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}
?>
<div class="row">
  <div class="col-md-6">
    <img src="/mi_tortuga_final/assets/images/placeholder.png" class="img-fluid" alt="producto">
  </div>
  <div class="col-md-6">
    <h2><?php echo htmlspecialchars($p['name']); ?></h2>
    <p><?php echo nl2br(htmlspecialchars($p['description'])); ?></p>
    <h4>$<?php echo number_format($p['price'],2); ?></h4>
    <form method="post">
      <input type="number" name="qty" value="1" min="1" class="form-control mb-2" style="width:120px;">
      <input type="hidden" name="add_id" value="<?php echo $p['id']; ?>">
      <button class="btn btn-success">Agregar al carrito</button>
    </form>
  </div>
</div>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_id'])) {
    addToCart(intval($_POST['add_id']), intval($_POST['qty']));
    header('Location: /mi_tortuga_final/cart.php');
    exit;
}
require_once __DIR__ . '/includes/footer.php';
?>
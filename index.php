<?php
require_once __DIR__ . '/includes/header.php';
$products = getProducts();
?>
<h1>Catálogo</h1>
<div class="row">
<?php foreach($products as $p): ?>
  <div class="col-md-4 mb-3">
    <div class="card h-100">
      <img src="/mi_tortuga_final/assets/images/placeholder.png" class="card-img-top" alt="producto">
      <div class="card-body">
        <h5 class="card-title"><?php echo htmlspecialchars($p['name']); ?></h5>
        <p class="card-text">$<?php echo number_format($p['price'],2); ?></p>
        <p class="card-text"><?php echo htmlspecialchars(substr($p['description'],0,80)); ?>...</p>
        <a href="/mi_tortuga_final/product.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-primary">Ver</a>
        <form method="post" class="d-inline">
          <input type="hidden" name="add_id" value="<?php echo $p['id']; ?>">
          <button class="btn btn-sm btn-success">Agregar</button>
        </form>
      </div>
    </div>
  </div>
<?php endforeach; ?>
</div>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_id'])) {
    addToCart(intval($_POST['add_id']),1);
    header('Location: /mi_tortuga_final/cart.php');
    exit;
}
require_once __DIR__ . '/includes/footer.php';
?>
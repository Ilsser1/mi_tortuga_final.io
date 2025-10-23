<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
global $mysqli;
// delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $mysqli->prepare("DELETE FROM products WHERE id=?");
    $stmt->bind_param('i',$id);
    $stmt->execute();
    header('Location: /mi_tortuga_final/admin/products.php');
    exit;
}
// add
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $stmt = $mysqli->prepare("INSERT INTO products (name,description,price,stock) VALUES (?,?,?,?)");
    $stmt->bind_param('ssdi', $_POST['name'], $_POST['description'], $_POST['price'], $_POST['stock']);
    $stmt->execute();
    header('Location: /mi_tortuga_final/admin/products.php');
    exit;
}
// edit show
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $prod = getProduct($edit_id);
}
// edit save
if ($_SERVER['REQUEST_METHOD'] === 'POST' and isset($_POST['action']) and $_POST['action'] === 'edit') {
    $stmt = $mysqli->prepare("UPDATE products SET name=?, description=?, price=?, stock=? WHERE id=?");
    $stmt->bind_param('ssdii', $_POST['name'], $_POST['description'], $_POST['price'], $_POST['stock'], $_POST['id']);
    $stmt->execute();
    header('Location: /mi_tortuga_final/admin/products.php');
    exit;
}

$products = getProducts();
require_once __DIR__ . '/../includes/header.php';
?>
<h1>Productos</h1>
<div class="row">
  <div class="col-md-6">
    <h4>Agregar producto</h4>
    <form method="post">
      <input type="hidden" name="action" value="add">
      <input class="form-control mb-2" name="name" placeholder="Nombre" required>
      <textarea class="form-control mb-2" name="description" placeholder="Descripción"></textarea>
      <input class="form-control mb-2" name="price" placeholder="Precio" required>
      <input class="form-control mb-2" name="stock" placeholder="Stock" required>
      <button class="btn btn-success">Agregar</button>
    </form>
    <?php if(isset($prod)): ?>
      <hr>
      <h4>Editar producto</h4>
      <form method="post">
        <input type="hidden" name="action" value="edit">
        <input type="hidden" name="id" value="<?php echo $prod['id']; ?>">
        <input class="form-control mb-2" name="name" value="<?php echo htmlspecialchars($prod['name']); ?>" required>
        <textarea class="form-control mb-2" name="description"><?php echo htmlspecialchars($prod['description']); ?></textarea>
        <input class="form-control mb-2" name="price" value="<?php echo $prod['price']; ?>" required>
        <input class="form-control mb-2" name="stock" value="<?php echo $prod['stock']; ?>" required>
        <button class="btn btn-primary">Guardar cambios</button>
        <a href="/mi_tortuga_final/admin/products.php" class="btn btn-secondary">Cancelar</a>
      </form>
    <?php endif; ?>
  </div>
  <div class="col-md-6">
    <h4>Listado</h4>
    <table class="table">
      <thead><tr><th>ID</th><th>Nombre</th><th>Precio</th><th>Stock</th><th>Acciones</th></tr></thead>
      <tbody>
      <?php foreach($products as $p): ?>
        <tr>
          <td><?php echo $p['id']; ?></td>
          <td><?php echo htmlspecialchars($p['name']); ?></td>
          <td><?php echo number_format($p['price'],2); ?></td>
          <td><?php echo $p['stock']; ?></td>
          <td>
            <a href="/mi_tortuga_final/admin/products.php?edit=<?php echo $p['id']; ?>" class="btn btn-sm btn-primary">Editar</a>
            <a href="/mi_tortuga_final/admin/products.php?delete=<?php echo $p['id']; ?>" onclick="return confirm('Eliminar producto?')" class="btn btn-sm btn-danger">Eliminar</a>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
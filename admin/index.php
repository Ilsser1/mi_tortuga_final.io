<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
require_once __DIR__ . '/../includes/header.php';
?>
<h1>Panel Admin</h1>
<p><a href="/mi_tortuga_final/admin/products.php" class="btn btn-sm btn-primary">Gestionar Productos</a> <a href="/mi_tortuga_final/admin/logout.php" class="btn btn-sm btn-secondary">Cerrar sesión</a></p>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
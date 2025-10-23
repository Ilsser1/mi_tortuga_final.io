<?php require_once __DIR__ . '/functions.php'; ?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Mi Tortuga - Tienda</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="/mi_tortuga_final/assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container">
    <a class="navbar-brand" href="/mi_tortuga_final/index.php">Mi Tortuga</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto">
        <?php if(isset($_SESSION['user_id'])): ?>
          <li class="nav-item"><a class="nav-link" href="/mi_tortuga_final/profile.php">Perfil</a></li>
          <li class="nav-item"><a class="nav-link" href="/mi_tortuga_final/logout.php">Salir</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="/mi_tortuga_final/login.php">Ingresar</a></li>
          <li class="nav-item"><a class="nav-link" href="/mi_tortuga_final/register.php">Registrar</a></li>
        <?php endif; ?>
        <li class="nav-item"><a class="nav-link" href="/mi_tortuga_final/cart.php">Carrito (<?php echo array_sum(cartItems()); ?>)</a></li>
        <li class="nav-item"><a class="nav-link" href="/mi_tortuga_final/admin/login.php">Admin</a></li>
      </ul>
    </div>
  </div>
</nav>
<div class="container my-4">
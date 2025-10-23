<?php
require_once __DIR__ . '/../includes/functions.php';
if (session_status() == PHP_SESSION_NONE) session_start();
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['user'] ?? '';
    $pass = $_POST['pass'] ?? '';
    if ($user === 'admin' && $pass === '1234') {
        $_SESSION['admin_logged'] = true;
        header('Location: /mi_tortuga_final/admin/index.php');
        exit;
    } else {
        $err = 'Credenciales inválidas.';
    }
}
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin Login</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head><body class="bg-light"><div class="container py-5"><div class="row justify-content-center"><div class="col-md-5"><div class="card"><div class="card-body"><h3 class="card-title">Admin - Iniciar sesión</h3><?php if($err) echo '<div class="alert alert-danger">'.$err.'</div>'; ?><form method="post"><input class="form-control mb-2" name="user" placeholder="Usuario" required><input class="form-control mb-2" name="pass" type="password" placeholder="Contraseña" required><button class="btn btn-primary">Entrar</button></form></div></div></div></div></div></body></html>
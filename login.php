<?php
require_once __DIR__ . '/includes/header.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    global $mysqli;
    $email = $mysqli->real_escape_string($_POST['email']);
    $pass = $_POST['password'];
    $res = $mysqli->query("SELECT * FROM users WHERE email='$email' LIMIT 1");
    if ($res && $res->num_rows) {
        $u = $res->fetch_assoc();
        if (password_verify($pass, $u['password'])) {
            $_SESSION['user_id'] = $u['id'];
            header('Location: index.php');
            exit;
        }
    }
    echo '<div class="alert alert-danger">Credenciales inválidas.</div>';
}
?>
<h1>Ingresar</h1>
<form method="post">
  <input class="form-control mb-2" name="email" type="email" required placeholder="Correo">
  <input class="form-control mb-2" name="password" type="password" required placeholder="Contraseña">
  <button class="btn btn-primary">Entrar</button>
</form>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
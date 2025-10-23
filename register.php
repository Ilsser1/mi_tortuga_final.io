<?php
require_once __DIR__ . '/includes/header.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    global $mysqli;
    $name = $mysqli->real_escape_string($_POST['name']);
    $email = $mysqli->real_escape_string($_POST['email']);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $stmt = $mysqli->prepare("INSERT INTO users (name,email,password) VALUES (?,?,?)");
    $stmt->bind_param('sss',$name,$email,$pass);
    if ($stmt->execute()) {
        echo '<div class="alert alert-success">Registrado. <a href="login.php">Ingresa</a></div>';
    } else {
        echo '<div class="alert alert-danger">Error: ' . $mysqli->error . '</div>';
    }
}
?>
<h1>Registro</h1>
<form method="post">
  <input class="form-control mb-2" name="name" placeholder="Nombre" required>
  <input class="form-control mb-2" name="email" type="email" placeholder="Correo" required>
  <input class="form-control mb-2" name="password" type="password" placeholder="Contraseña" required>
  <button class="btn btn-primary">Registrar</button>
</form>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
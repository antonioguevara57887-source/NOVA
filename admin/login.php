<?php
session_start();

// Si ya tiene sesión activa, redirigir según rol
if (isset($_SESSION['idRol'])) {
    header('Location: index.php');
    exit;
}
if (isset($_SESSION['maestro_id'])) {
    header('Location: maestro.php');
    exit;
}

require_once 'class/Usuario.php';
require_once 'class/Conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email    = isset($_POST['email'])    ? trim($_POST['email'])    : null;
    $password = isset($_POST['password']) ? trim($_POST['password']) : null;

    // ── 1) Intentar como admin o superadmin ───────────────────────────────────
    $usuario = new Usuario();
    $usuario->setEmail($email);
    $usuario->setPassword($password);
    if ($usuario->logIn()) {
        // logIn() ya guarda $_SESSION['idRol'] y $_SESSION['nombre']
        header('Location: index.php');
        exit;
    }

    // ── 2) Intentar como maestro ──────────────────────────────────────────────
    $con = new Conexion();
    $q   = $con->prepare("SELECT id, nombre, apellidos FROM maestros WHERE (usuario = :u1 OR email = :u2) AND password = :p LIMIT 1");
    $q->execute([':u1' => $email, ':u2' => $email, ':p' => $password]);
    $maestro = $q->fetch(PDO::FETCH_ASSOC);
    $con = null;

    if ($maestro) {
        $_SESSION['maestro_id']     = $maestro['id'];
        $_SESSION['maestro_nombre'] = $maestro['nombre'] . ' ' . $maestro['apellidos'];
        header('Location: maestro.php');
        exit;
    }

    // ── 3) Credenciales incorrectas ───────────────────────────────────────────
    header('Location: login.php?error=1');
    exit;
}
?>
<!DOCTYPE HTML>
<html>
<head>
    <title>CPANEL Login</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="assets/css/adminlte.css">
    <script src="assets/plugins/jquery/jquery.min.js"></script>
    <script src="assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<!-- Modal Login -->
<div class="modal fade" id="LoginModal" tabindex="-1" role="dialog" aria-labelledby="LoginModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="LoginModalTitle">Acceso al CPANEL</h5>
      </div>
      <div class="modal-body">
        <img src="assets/img/logo.png" class="d-block mx-auto" style="width: 35%;">
        <br>
        <form action="login.php" method="post">

          <div class="form-group">
            <label for="email">Usuario</label>
            <input class="form-control" type="text" name="email" id="email" required autofocus>
          </div>

          <div class="form-group">
            <label for="password">Contrasena</label>
            <input class="form-control" type="password" name="password" id="password" required>
          </div>

          <div class="modal-footer">
            <button type="submit" class="btn btn-primary">Ingresar</button>
            <a href="../index.php" class="btn btn-secondary">Cerrar</a>
          </div>

        </form>

        <?php if (isset($_GET['error'])): ?>
          <small class="alert alert-danger d-block text-center mt-2">
            Email o contrasena incorrectos, por favor verificalos e intentalo de nuevo.
          </small>
        <?php endif; ?>

      </div>
    </div>
  </div>
</div>

<script>
$(document).ready(function() {
    $('#LoginModal').modal({backdrop: 'static', keyboard: false});
    $('#LoginModal').modal('toggle');
});
</script>
</body>
</html>

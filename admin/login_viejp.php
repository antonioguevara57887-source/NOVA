<?php
session_start();

if(isset($_SESSION['idRol'])){
  header('Location: index.php');
  exit;
}
if(isset($_SESSION['maestro_id'])){
  header('Location: maestro.php');
  exit;
}

require_once 'class/Usuario.php';
require_once 'class/Conexion.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $email    = isset($_POST['email'])    ? trim($_POST['email'])    : null;
    $password = isset($_POST['password']) ? trim($_POST['password']) : null;

    // 1) Intentar login como admin/usuario normal
    $usuario = new Usuario();
    $usuario->setEmail($email);
    $usuario->setPassword($password);
    if($usuario->logIn()){
        header('Location: index.php');
        exit;
    }

    // 2) Intentar login como maestro (por usuario o email)
    $con = new Conexion();
    $q   = $con->prepare("SELECT id, nombre, apellidos FROM maestros WHERE (usuario = :u1 OR email = :u2) AND password = :p LIMIT 1");
    $q->execute([':u1' => $email, ':u2' => $email, ':p' => $password]);
    $maestro = $q->fetch(PDO::FETCH_ASSOC);
    $con = null;

    if($maestro){
        $_SESSION['maestro_id']     = $maestro['id'];
        $_SESSION['maestro_nombre'] = $maestro['nombre'] . ' ' . $maestro['apellidos'];
        header('Location: maestro.php');
        exit;
    }

    // 3) Ninguno coincide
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
   <!-- Theme style -->
   <link rel="stylesheet" href="assets/css/adminlte.css">
<!-- jQuery -->
<script src="assets/plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<!-- Modal -->
<div class="modal fade" id="LoginModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">Acceso al CPANEL</h5>
      </div>
      <div class="modal-body">
      <img src="assets/img/logo.png" class="d-block mx-auto" style="width: 35%;">
      <br>
      
      <form action="login.php" method="post">

          <div class="form-group">
          <label for="email">Usuario</label>
          <input class="form-control" type="text" name="email" id="email" value="" required>
          </div>

          <div class="form-group">
          <label for="password">Contraseña</label>
          <input class="form-control" type="password" name="password" id="password" value="" required>
          </div>

          <div class="modal-footer">
              <button type="submit" class="btn btn-primary">Ingresar</button>
              <a href="../index.php" class="btn btn-secondary">Cerrar</a>
            </div>
      </form>

      <div>
              <?php if(isset($_GET['error'])){ ?>
                <small class="alert alert-danger d-block text-center">Email o contraseña incorrectos, por favor verifíquelos y vuelva a intentarlo.</small>
              <?php } ?>
     </div>
     
      </div>
    </div>
  </div>
</div>
  
<script>
  $( document ).ready(function() {
    $('#LoginModal').modal({backdrop: 'static', keyboard: false})
    $('#LoginModal').modal('toggle')
  });
</script>
</body>
</html>

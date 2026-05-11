<?php
require_once '../../class/Maestro.php';

$idMaestro = isset($_REQUEST['idMaestro']) ? $_REQUEST['idMaestro'] : null;

if ($idMaestro) {
    $maestro = Maestro::buscarPorId($idMaestro);
} else {
    $maestro = new Maestro();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre    = isset($_POST['nombre'])    ? $_POST['nombre']    : null;
    $apellidos = isset($_POST['apellidos']) ? $_POST['apellidos'] : null;
    $email     = isset($_POST['email'])     ? $_POST['email']     : null;

    $maestro->setNombre($nombre);
    $maestro->setApellidos($apellidos);
    $maestro->setEmail($email);
    $maestro->guardar();
    header('Location: index.php');
    exit;
}

include_once '../../assets/template/header.php';
?>

<!-- Main content -->
    <div class="content" id="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col">
            <a href="index.php" class="btn btn-warning">Regresar</a><br>

            <?php $title = isset($_REQUEST['idMaestro']) ? 'Editar' : 'Registrar nuevo'; ?>

            <div style="width:80%; margin-left:10%; background-color:white; padding:20px; border-radius:10px;">
              <h4 class="text-center"><?php echo $title; ?> maestro</h4><br>

              <form action="save.php" method="post" id="form">

                <input type="hidden" name="idMaestro" value="<?php echo $maestro->getIdMaestro(); ?>">

                <div class="form-group">
                  <label for="nombre">Nombre(s) *</label>
                  <input class="form-control" type="text" name="nombre" id="nombre"
                         value="<?php echo htmlspecialchars($maestro->getNombre() ?? ''); ?>" required>
                </div>

                <div class="form-group">
                  <label for="apellidos">Apellidos *</label>
                  <input class="form-control" type="text" name="apellidos" id="apellidos"
                         value="<?php echo htmlspecialchars($maestro->getApellidos() ?? ''); ?>" required>
                </div>

                <div class="form-group">
                  <label for="email">Email</label>
                  <input class="form-control" type="email" name="email" id="email"
                         value="<?php echo htmlspecialchars($maestro->getEmail() ?? ''); ?>">
                </div>

                <div class="form-group">
                  <input type="submit" class="btn btn-default btn-custom" value="Guardar información">
                </div>

              </form>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
<?php include_once '../../assets/template/footer.php'; ?>

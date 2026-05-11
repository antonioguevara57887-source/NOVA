<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
require_once '../../class/Alumno.php';

$idAlumno = isset($_REQUEST['idAlumno']) ? $_REQUEST['idAlumno'] : null;

if ($idAlumno) {
    $alumno = Alumno::buscarPorId($idAlumno);
} else {
    $alumno = new Alumno();
}

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $numeroControl = isset($_POST['numeroControl']) ? $_POST['numeroControl'] : null;
    $nombre        = isset($_POST['nombre'])        ? $_POST['nombre']        : null;
    $apellidos     = isset($_POST['apellidos'])     ? $_POST['apellidos']     : null;
    $email         = isset($_POST['email'])         ? $_POST['email']         : null;
    $celular       = isset($_POST['celular'])       ? $_POST['celular']       : null;
    $idGrupo       = isset($_POST['idGrupo'])       ? $_POST['idGrupo']       : null;

    $alumno->setNumeroControl($numeroControl);
    $alumno->setNombre($nombre);
    $alumno->setApellidos($apellidos);
    $alumno->setEmail($email);
    $alumno->setCelular($celular);
    $alumno->setIdGrupo($idGrupo);
    $alumno->guardar();
    header('Location: index.php?cleared=1');
    exit;
}

$grupos = Alumno::obtenerGrupos();

include_once '../../assets/template/header.php';
?>

<!-- Main content -->
    <div class="content" id="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col">
            <a href="index.php" class="btn btn-warning">Regresar</a><br>

            <?php $title = isset($_REQUEST['idAlumno']) ? 'Editar' : 'Registrar nuevo'; ?>

            <div style="width:80%; margin-left:10%; background-color: white; padding:20px; border-radius:10px;">
              <h4 class="text-center"><?php echo $title; ?> alumno</h4><br>

              <form action="save.php" method="post" id="form">

                <input type="hidden" name="idAlumno" value="<?php echo $alumno->getIdAlumno(); ?>">

                <div class="form-group">
                  <label for="numeroControl">No. de Control *</label>
                  <input class="form-control" type="text" name="numeroControl" id="numeroControl"
                         value="<?php echo htmlspecialchars($alumno->getNumeroControl() ?? ''); ?>" required>
                </div>

                <div class="form-group">
                  <label for="nombre">Nombre(s) *</label>
                  <input class="form-control" type="text" name="nombre" id="nombre"
                         value="<?php echo htmlspecialchars($alumno->getNombre() ?? ''); ?>" required>
                </div>

                <div class="form-group">
                  <label for="apellidos">Apellidos *</label>
                  <input class="form-control" type="text" name="apellidos" id="apellidos"
                         value="<?php echo htmlspecialchars($alumno->getApellidos() ?? ''); ?>" required>
                </div>

                <div class="form-group">
                  <label for="email">Email</label>
                  <input class="form-control" type="email" name="email" id="email"
                         value="<?php echo htmlspecialchars($alumno->getEmail() ?? ''); ?>">
                </div>

                <div class="form-group">
                  <label for="celular">Celular</label>
                  <input class="form-control" type="text" name="celular" id="celular"
                         value="<?php echo htmlspecialchars($alumno->getCelular() ?? ''); ?>">
                </div>

                <div class="form-group">
                  <label for="idGrupo">Grupo *</label>
                  <select class="form-control" name="idGrupo" id="idGrupo" required>
                    <option value="">Selecciona una opción</option>
                    <?php foreach ($grupos as $g): ?>
                      <option value="<?php echo $g['id']; ?>"
                        <?php if ($alumno->getIdGrupo() == $g['id']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($g['nombre']); ?> – Semestre <?php echo $g['semestre']; ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>

                <div class="form-group">
                  <input type="submit" class="btn btn-default btn-custom" value="Guardar información">
                </div>

              </form>
            </div>

          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
<?php
include_once '../../assets/template/footer.php';
?>

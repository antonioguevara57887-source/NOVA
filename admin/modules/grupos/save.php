<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
require_once '../../class/Grupo.php';

$idGrupo = isset($_REQUEST['idGrupo']) ? $_REQUEST['idGrupo'] : null;

if ($idGrupo) {
    $grupo = Grupo::buscarPorId($idGrupo);
} else {
    $grupo = new Grupo();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre   = isset($_POST['nombre'])   ? $_POST['nombre']   : null;
    $semestre = isset($_POST['semestre']) ? $_POST['semestre'] : null;

    $grupo->setNombre($nombre);
    $grupo->setSemestre($semestre);
    $grupo->guardar();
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

            <?php $title = isset($_REQUEST['idGrupo']) ? 'Editar' : 'Registrar nuevo'; ?>

            <div style="width:80%; margin-left:10%; background-color:white; padding:20px; border-radius:10px;">
              <h4 class="text-center"><?php echo $title; ?> grupo</h4><br>

              <form action="save.php" method="post" id="form">

                <input type="hidden" name="idGrupo" value="<?php echo $grupo->getIdGrupo(); ?>">

                <div class="form-group">
                  <label for="nombre">Nombre del grupo *</label>
                  <input class="form-control" type="text" name="nombre" id="nombre"
                         value="<?php echo htmlspecialchars($grupo->getNombre() ?? ''); ?>"
                         placeholder="Ej. A, B, K" required>
                </div>

                <div class="form-group">
                  <label for="semestre">Semestre *</label>
                  <input class="form-control" type="number" name="semestre" id="semestre"
                         value="<?php echo htmlspecialchars($grupo->getSemestre() ?? ''); ?>"
                         min="1" max="12" placeholder="Ej. 1" required>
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

<script>history.replaceState(null, "", location.href);</script>
<?php include_once '../../assets/template/footer.php'; ?>

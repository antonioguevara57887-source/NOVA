<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
include_once ('../../assets/template/header.php');
require_once ('../../class/Grupo.php');
$grupos = Grupo::recuperarTodos();
?>
<!-- Main content -->
    <div class="content" id="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col">
            <h3 class="text-center">Administrar Grupos</h3>

            <a href="save.php" class="btn btn-default btn-custom"><i class="fas fa-plus"></i> Nuevo Grupo</a><br><br>

            <?php if (count($grupos) > 0): ?>
            <table class="table table-bordered" id="table-data">
              <thead class="thead-dark">
                <tr>
                  <th>Nombre</th>
                  <th>Semestre</th>
                  <th>Total Alumnos</th>
                  <th>Editar</th>
                  <th>Eliminar</th>
                </tr>
              </thead>
              <tbody>
              <?php foreach ($grupos as $item): ?>
                <tr>
                  <td><?php echo htmlspecialchars($item['nombre']); ?></td>
                  <td><?php echo htmlspecialchars($item['semestre']); ?></td>
                  <td><?php echo htmlspecialchars($item['total_alumnos']); ?></td>
                  <td class="text-center">
                    <a href="save.php?idGrupo=<?php echo $item['id']; ?>" class="btn btn-warning far fa-edit"></a>
                  </td>
                  <td class="text-center">
                    <a href="delete.php?idGrupo=<?php echo $item['id']; ?>"
                       onclick="return swalConfirm(event, 'Eliminar grupo', 'Se eliminaran los alumnos relacionados')"
                       class="btn btn-danger far fa-trash-alt"></a>
                  </td>
                </tr>
              <?php endforeach; ?>
              </tbody>
            </table>
            <?php else: ?>
              <p class="alert alert-info">No hay grupos registrados</p>
            <?php endif; ?>

          </div>
        </div>
      </div>
    </div>
  </div>

<script>
// Limpiar historial del navegador al llegar aqui
if (window.history && window.history.replaceState) {
    window.history.replaceState(null, document.title, location.pathname);
}
</script>
<?php include_once '../../assets/template/footer.php'; ?>

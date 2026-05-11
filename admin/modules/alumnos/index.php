<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
include_once ('../../assets/template/header.php');
require_once ('../../class/Alumno.php');
$alumnos = Alumno::recuperarTodos();
?>
<!-- Main content -->
    <div class="content" id="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col">
            <h3 class="text-center">Administrar Alumnos</h3>

            <a href="save.php" class="btn btn-default btn-custom"><i class="fas fa-plus"></i> Nuevo Alumno</a><br><br>

            <?php if (count($alumnos) > 0): ?>
            <table class="table table-bordered" id="table-data">
              <thead class="thead-dark">
                <tr>
                  <th>No. Control</th>
                  <th>Nombre</th>
                  <th>Apellidos</th>
                  <th>Email</th>
                  <th>Celular</th>
                  <th>Grupo</th>
                  <th>Semestre</th>
                  <th>Editar</th>
                  <th>Eliminar</th>
                </tr>
              </thead>
              <tbody>
              <?php foreach ($alumnos as $item): ?>
                <tr>
                  <td><?php echo htmlspecialchars($item['numero_control']); ?></td>
                  <td><?php echo htmlspecialchars($item['nombre']); ?></td>
                  <td><?php echo htmlspecialchars($item['apellidos'] ?? '—'); ?></td>
                  <td><?php echo htmlspecialchars($item['email'] ?? '—'); ?></td>
                  <td><?php echo htmlspecialchars($item['celular'] ?? '—'); ?></td>
                  <td><?php echo htmlspecialchars($item['grupo'] ?? '—'); ?></td>
                  <td><?php echo htmlspecialchars($item['semestre'] ?? '—'); ?></td>
                  <td class="text-center">
                    <a href="save.php?idAlumno=<?php echo $item['id']; ?>" class="btn btn-warning far fa-edit"></a>
                  </td>
                  <td class="text-center">
                    <a href="delete.php?idAlumno=<?php echo $item['id']; ?>"
                       onclick="return swalConfirm(event, 'Eliminar alumno', 'Esta accion no se puede deshacer')"
                       class="btn btn-danger far fa-trash-alt"></a>
                  </td>
                </tr>
              <?php endforeach; ?>
              </tbody>
            </table>
            <?php else: ?>
              <p class="alert alert-info">No hay alumnos registrados</p>
            <?php endif; ?>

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

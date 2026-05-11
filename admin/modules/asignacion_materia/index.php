<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
session_start();
if ($_SESSION['idRol'] == null) {
    header('Location: ../../login.php');
}
include_once('../../assets/template/header.php');
require_once('../../class/Maestro.php');
require_once('../../class/Materia.php');
require_once('../../class/Conexion.php');

$maestros = Maestro::recuperarTodos();
$materias = Materia::recuperarTodos();

// Asignaciones actuales
$conexion = new Conexion();
$consulta = $conexion->prepare("
    SELECT m.id AS maestro_id, m.nombre AS maestro_nombre,
           mt.id AS materia_id, mt.nombre AS materia_nombre
    FROM maestros_materias mm
    JOIN maestros m  ON m.id  = mm.maestro_id
    JOIN materias mt ON mt.id = mm.materia_id
    ORDER BY m.nombre, mt.nombre
");
$consulta->execute();
$asignaciones = $consulta->fetchAll(PDO::FETCH_ASSOC);
$conexion = null;
?>

<!-- Main content -->
<div class="content" id="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col">
        <h3 class="text-center">Asignar Maestro ↔ Materia</h3>

        <!-- ── Formulario ─────────────────────────────────────────────────── -->
        <div class="frm-search">
          <form id="frmAsignacion">

            <div class="form-row align-items-end">
              <div class="form-group col-md-5">
                <label for="idMaestro">Maestro</label>
                <select class="form-control" id="idMaestro">
                  <option value="">-- Selecciona un maestro --</option>
                  <?php foreach ($maestros as $m): ?>
                    <option value="<?php echo $m['id']; ?>">
                      <?php echo htmlspecialchars($m['nombre'] . ' ' . ($m['apellidos'] ?? '')); ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="form-group col-md-5">
                <label for="idMateria">Materia</label>
                <select class="form-control" id="idMateria">
                  <option value="">-- Selecciona una materia --</option>
                  <?php foreach ($materias as $mt): ?>
                    <option value="<?php echo $mt['id']; ?>">
                      <?php echo htmlspecialchars($mt['nombre']); ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>

            <button type="button" class="btn btn-success" onclick="enviar('asignar')">Asignar</button>
            <button type="button" class="btn btn-danger"  onclick="quitarSeleccionado()">Quitar</button>

          </form>
        </div>

        <br>

        <!-- ── Tabla de asignaciones ──────────────────────────────────────── -->
        <table class="table table-bordered" id="table-data">
          <thead class="thead-dark">
            <tr>
              <th>Maestro</th>
              <th>Materia</th>
            </tr>
          </thead>
          <tbody>
            <?php if (count($asignaciones) > 0): ?>
              <?php foreach ($asignaciones as $a): ?>
                <tr class="fila-asignacion" style="cursor:pointer"
                    data-maestro-id="<?php echo $a['maestro_id']; ?>"
                    data-materia-id="<?php echo $a['materia_id']; ?>">
                  <td><?php echo htmlspecialchars($a['maestro_nombre']); ?></td>
                  <td><?php echo htmlspecialchars($a['materia_nombre']); ?></td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="2" class="text-center">No hay asignaciones registradas</td></tr>
            <?php endif; ?>
          </tbody>
        </table>

      </div>
    </div>
  </div>
</div>
</div>

<script>
// Click en fila → selecciona maestro y materia en los combos
document.querySelectorAll('.fila-asignacion').forEach(function(fila) {
    fila.addEventListener('click', function() {
        document.querySelectorAll('.fila-asignacion').forEach(f => f.classList.remove('table-active'));
        this.classList.add('table-active');
        document.getElementById('idMaestro').value = this.dataset.maestroId;
        document.getElementById('idMateria').value = this.dataset.materiaId;
    });
});

function enviar(accion) {
    var maestro = document.getElementById('idMaestro').value;
    var materia = document.getElementById('idMateria').value;

    if (!maestro || !materia) {
        Swal.fire({type:'warning',title:'Selecciona un maestro y una materia',timer:2000,showConfirmButton:false});
        return;
    }

    var form = document.createElement('form');
    form.method = 'POST';
    form.action = 'acciones.php';
    var campos = { accion: accion, idMaestro: maestro, idMateria: materia };
    for (var k in campos) {
        var i = document.createElement('input');
        i.type = 'hidden'; i.name = k; i.value = campos[k];
        form.appendChild(i);
    }
    document.body.appendChild(form);
    form.submit();
}

function quitarSeleccionado() {
    var maestro = document.getElementById('idMaestro').value;
    var materia = document.getElementById('idMateria').value;
    if (!maestro || !materia) {
        Swal.fire({type:'warning',title:'Selecciona una fila de la tabla primero',timer:2000,showConfirmButton:false}); return;
    }
    Swal.fire({
        type:'warning', title:'Quitar asignacion',
        text:'¿Seguro que deseas quitar esta asignacion?',
        showCancelButton:true, confirmButtonColor:'#d33',
        confirmButtonText:'Si, quitar', cancelButtonText:'Cancelar'
    }).then(function(result){
        if(!result.isConfirmed) return;
        enviar('quitar');
    });
}
</script>


<script>
// Limpiar historial del navegador al llegar aqui
if (window.history && window.history.replaceState) {
    window.history.replaceState(null, document.title, location.pathname);
}
</script>
<?php include_once '../../assets/template/footer.php'; ?>

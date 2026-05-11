<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
session_start();
if ($_SESSION['idRol'] == null) {
    header('Location: ../../login.php');
}
include_once('../../assets/template/header.php');
require_once('../../class/Conexion.php');
require_once('../../class/Maestro.php');
require_once('../../class/Materia.php');
require_once('../../class/Grupo.php');

$maestros = Maestro::recuperarTodos();
$materias = Materia::recuperarTodos();
$grupos   = Grupo::recuperarTodos();

// Asignaciones actuales
$con = new Conexion();
$q   = $con->prepare("
    SELECT mmg.maestro_id, mmg.materia_id, mmg.grupo_id,
           m.nombre  AS maestro_nombre,
           mt.nombre AS materia_nombre,
           g.nombre  AS grupo_nombre,
           g.semestre
    FROM maestro_materia_grupo mmg
    JOIN maestros m  ON m.id  = mmg.maestro_id
    JOIN materias mt ON mt.id = mmg.materia_id
    JOIN grupos   g  ON g.id  = mmg.grupo_id
    ORDER BY m.nombre, mt.nombre, g.semestre, g.nombre
");
$q->execute();
$asignaciones = $q->fetchAll(PDO::FETCH_ASSOC);
$con = null;
?>

<div class="content" id="content">
  <div class="container-fluid">
    <div class="row"><div class="col">

      <h3 class="text-center">Asignar Materia a Maestro y Grupo</h3>

      <!-- Formulario -->
      <div class="frm-search">
        <form id="frmAsignacion">

          <div class="form-row align-items-end">
            <div class="form-group col-md-4">
              <label>Maestro</label>
              <select class="form-control" id="idMaestro">
                <option value="">-- Selecciona maestro --</option>
                <?php foreach ($maestros as $m): ?>
                  <option value="<?php echo $m['id']; ?>">
                    <?php echo htmlspecialchars($m['nombre'] . ' ' . ($m['apellidos'] ?? '')); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group col-md-4">
              <label>Materia</label>
              <select class="form-control" id="idMateria">
                <option value="">-- Selecciona materia --</option>
                <?php foreach ($materias as $mt): ?>
                  <option value="<?php echo $mt['id']; ?>">
                    <?php echo htmlspecialchars($mt['nombre']); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group col-md-4">
              <label>Grupo</label>
              <select class="form-control" id="idGrupo">
                <option value="">-- Selecciona grupo --</option>
                <?php foreach ($grupos as $g): ?>
                  <option value="<?php echo $g['id']; ?>">
                    Semestre <?php echo $g['semestre']; ?> - <?php echo htmlspecialchars($g['nombre']); ?>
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

      <!-- Tabla -->
      <table class="table table-bordered" id="table-data">
        <thead class="thead-dark">
          <tr>
            <th>Maestro</th>
            <th>Materia</th>
            <th>Grupo</th>
            <th>Semestre</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($asignaciones) > 0): ?>
            <?php foreach ($asignaciones as $a): ?>
              <tr class="fila-asignacion" style="cursor:pointer"
                  data-maestro="<?php echo $a['maestro_id']; ?>"
                  data-materia="<?php echo $a['materia_id']; ?>"
                  data-grupo="<?php echo $a['grupo_id']; ?>">
                <td><?php echo htmlspecialchars($a['maestro_nombre']); ?></td>
                <td><?php echo htmlspecialchars($a['materia_nombre']); ?></td>
                <td><?php echo htmlspecialchars($a['grupo_nombre']); ?></td>
                <td><?php echo htmlspecialchars($a['semestre']); ?></td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="4" class="text-center">No hay asignaciones registradas</td></tr>
          <?php endif; ?>
        </tbody>
      </table>

    </div></div>
  </div>
</div>
</div>

<script>
// Click en fila → llena los selects
document.querySelectorAll('.fila-asignacion').forEach(function(fila) {
    fila.addEventListener('click', function() {
        document.querySelectorAll('.fila-asignacion').forEach(f => f.classList.remove('table-active'));
        this.classList.add('table-active');
        document.getElementById('idMaestro').value = this.dataset.maestro;
        document.getElementById('idMateria').value = this.dataset.materia;
        document.getElementById('idGrupo').value   = this.dataset.grupo;
    });
});

function enviar(accion) {
    var maestro = document.getElementById('idMaestro').value;
    var materia = document.getElementById('idMateria').value;
    var grupo   = document.getElementById('idGrupo').value;

    if (!maestro || !materia || !grupo) {
        Swal.fire({type:'warning',title:'Selecciona maestro, materia y grupo',timer:2000,showConfirmButton:false}); return;
    }

    var form = document.createElement('form');
    form.method = 'POST';
    form.action = 'acciones.php';
    var campos = { accion: accion, idMaestro: maestro, idMateria: materia, idGrupo: grupo };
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
    var grupo   = document.getElementById('idGrupo').value;
    if (!maestro || !materia || !grupo) {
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

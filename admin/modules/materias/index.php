<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
session_start();
if ($_SESSION['idRol'] == null) {
    header('Location: ../../login.php');
}
include_once('../../assets/template/header.php');
require_once('../../class/Materia.php');

$materias = Materia::recuperarTodos();
?>

<!-- Main content -->
<div class="content" id="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col">
        <h3 class="text-center">Administrar Materias</h3>

        <!-- ── Formulario ─────────────────────────────────────────────────── -->
        <div class="frm-search">
          <form id="frmMateria">
            <input type="hidden" id="idMateria" value="">

            <div class="form-row align-items-end">
              <div class="form-group col-md-6">
                <label for="nombre">Nombre de la materia</label>
                <input type="text" class="form-control" id="nombre" placeholder="Ej. Matemáticas, Programación...">
              </div>
            </div>

            <button type="button" class="btn btn-success" onclick="agregarMateria()">Agregar</button>
            <button type="button" class="btn btn-primary" onclick="actualizarMateria()">Actualizar</button>
            <button type="button" class="btn btn-danger"  onclick="eliminarMateria()">Eliminar</button>
          </form>
        </div>

        <br>

        <!-- ── Tabla ──────────────────────────────────────────────────────── -->
        <table class="table table-bordered" id="table-data">
          <thead class="thead-dark">
            <tr>
              <th>ID</th>
              <th>Nombre</th>
            </tr>
          </thead>
          <tbody>
            <?php if (count($materias) > 0): ?>
              <?php foreach ($materias as $item): ?>
                <tr class="fila-materia" style="cursor:pointer"
                    data-id="<?php echo $item['id']; ?>"
                    data-nombre="<?php echo htmlspecialchars($item['nombre']); ?>">
                  <td><?php echo $item['id']; ?></td>
                  <td><?php echo htmlspecialchars($item['nombre']); ?></td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="2" class="text-center">No hay materias registradas</td></tr>
            <?php endif; ?>
          </tbody>
        </table>

      </div>
    </div>
  </div>
</div>
</div>

<script>
// Click en fila → llena el formulario
document.querySelectorAll('.fila-materia').forEach(function(fila) {
    fila.addEventListener('click', function() {
        document.querySelectorAll('.fila-materia').forEach(f => f.classList.remove('table-active'));
        this.classList.add('table-active');
        document.getElementById('idMateria').value = this.dataset.id;
        document.getElementById('nombre').value    = this.dataset.nombre;
    });
});

function agregarMateria() {
    var nombre = document.getElementById('nombre').value.trim();
    if (!nombre) { Swal.fire({type:'warning',title:'El nombre es obligatorio',timer:2000,showConfirmButton:false}); return; }
    enviar('agregar');
}

function actualizarMateria() {
    if (!document.getElementById('idMateria').value) {
        Swal.fire({type:'warning',title:'Selecciona una materia de la tabla primero',timer:2000,showConfirmButton:false}); return;
    }
    enviar('actualizar');
}

function eliminarMateria() {
    var id = document.getElementById('idMateria').value;
    if (!id) { Swal.fire({type:'warning',title:'Selecciona una materia de la tabla primero',timer:2000,showConfirmButton:false}); return; }
    Swal.fire({
        type:'warning', title:'Eliminar materia',
        text:'¿Seguro que deseas eliminar esta materia?',
        showCancelButton:true, confirmButtonColor:'#d33',
        confirmButtonText:'Si, eliminar', cancelButtonText:'Cancelar'
    }).then(function(result){
        if(!result.isConfirmed) return;
        enviar('eliminar');
    });
}

function enviar(accion) {
    var form = document.createElement('form');
    form.method = 'POST';
    form.action = 'acciones.php';
    var campos = {
        accion:    accion,
        idMateria: document.getElementById('idMateria').value,
        nombre:    document.getElementById('nombre').value.trim()
    };
    for (var k in campos) {
        var i = document.createElement('input');
        i.type = 'hidden'; i.name = k; i.value = campos[k];
        form.appendChild(i);
    }
    document.body.appendChild(form);
    form.submit();
}
</script>


<script>
// Limpiar historial del navegador al llegar aqui
if (window.history && window.history.replaceState) {
    window.history.replaceState(null, document.title, location.pathname);
}
</script>
<?php include_once '../../assets/template/footer.php'; ?>

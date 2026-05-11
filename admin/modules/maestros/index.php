<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
session_start();
if ($_SESSION['idRol'] == null) {
    header('Location: ../../login.php');
}
include_once('../../assets/template/header.php');
require_once('../../class/Maestro.php');

$maestros = Maestro::recuperarTodos();
?>

<!-- Main content -->
<div class="content" id="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col">
        <h3 class="text-center">Administrar Maestros</h3>

        <!-- ── Formulario ───────────────────────────────────────────────── -->
        <div class="frm-search">
          <form id="frmMaestro">
            <input type="hidden" id="idMaestro" name="idMaestro" value="">

            <div class="form-row align-items-end">
              <div class="form-group col-md-3">
                <label for="nombre">Nombre</label>
                <input type="text" class="form-control" id="nombre" placeholder="Nombre(s)">
              </div>
              <div class="form-group col-md-3">
                <label for="apellidos">Apellidos</label>
                <input type="text" class="form-control" id="apellidos" placeholder="Apellidos">
              </div>
              <div class="form-group col-md-3">
                <label for="email">Email</label>
                <input type="email" class="form-control" id="email" placeholder="correo@ejemplo.com">
              </div>
              <div class="form-group col-md-3">
                <label for="usuario">Usuario</label>
                <input type="text" class="form-control" id="usuario" placeholder="Usuario">
              </div>
              <div class="form-group col-md-3">
                <label for="password">Contraseña</label>
                <input type="password" class="form-control" id="password" placeholder="Contraseña">
              </div>
            </div>

            <button type="button" class="btn btn-success" onclick="agregarMaestro()">Agregar</button>
            <button type="button" class="btn btn-primary" onclick="actualizarMaestro()">Actualizar</button>
            <button type="button" class="btn btn-danger"  onclick="eliminarMaestro()">Eliminar</button>
          </form>
        </div>

        <br>

        <!-- ── Tabla ────────────────────────────────────────────────────── -->
        <table class="table table-bordered" id="table-data">
          <thead class="thead-dark">
            <tr>
              <th>ID</th>
              <th>Nombre</th>
              <th>Apellidos</th>
              <th>Email</th>
              <th>Usuario</th>
            </tr>
          </thead>
          <tbody>
            <?php if (count($maestros) > 0): ?>
              <?php foreach ($maestros as $item): ?>
                <tr class="fila-maestro" style="cursor:pointer"
                    data-id="<?php echo $item['id']; ?>"
                    data-nombre="<?php echo htmlspecialchars($item['nombre']); ?>"
                    data-apellidos="<?php echo htmlspecialchars($item['apellidos'] ?? ''); ?>"
                    data-email="<?php echo htmlspecialchars($item['email'] ?? ''); ?>"
                    data-usuario="<?php echo htmlspecialchars($item['usuario'] ?? ''); ?>">
                  <td><?php echo $item['id']; ?></td>
                  <td><?php echo htmlspecialchars($item['nombre']); ?></td>
                  <td><?php echo htmlspecialchars($item['apellidos'] ?? '—'); ?></td>
                  <td><?php echo htmlspecialchars($item['email'] ?? '—'); ?></td>
                  <td><?php echo htmlspecialchars($item['usuario'] ?? '—'); ?></td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="5" class="text-center">No hay maestros registrados</td></tr>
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
document.querySelectorAll('.fila-maestro').forEach(function(fila) {
    fila.addEventListener('click', function() {
        document.querySelectorAll('.fila-maestro').forEach(f => f.classList.remove('table-active'));
        this.classList.add('table-active');
        document.getElementById('idMaestro').value  = this.dataset.id;
        document.getElementById('nombre').value     = this.dataset.nombre;
        document.getElementById('apellidos').value  = this.dataset.apellidos;
        document.getElementById('email').value      = this.dataset.email;
        document.getElementById('usuario').value    = this.dataset.usuario;
    });
});

function agregarMaestro() {
    var nombre = document.getElementById('nombre').value.trim();
    if (!nombre) { Swal.fire({type:'warning',title:'El nombre es obligatorio',timer:2000,showConfirmButton:false}); return; }
    enviar('agregar');
}

function actualizarMaestro() {
    if (!document.getElementById('idMaestro').value) {
        Swal.fire({type:'warning',title:'Selecciona un maestro de la tabla primero',timer:2000,showConfirmButton:false}); return;
    }
    enviar('actualizar');
}

function eliminarMaestro() {
    var id     = document.getElementById('idMaestro').value;
    var nombre = document.getElementById('nombre').value;
    if (!id) { Swal.fire({type:'warning',title:'Selecciona un maestro de la tabla primero',timer:2000,showConfirmButton:false}); return; }
    Swal.fire({
        type:'warning', title:'Eliminar maestro',
        text:'¿Seguro que deseas eliminar a "'+nombre+'"?',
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
        idMaestro: document.getElementById('idMaestro').value,
        nombre:    document.getElementById('nombre').value.trim(),
        apellidos: document.getElementById('apellidos').value.trim(),
        email:     document.getElementById('email').value.trim(),
        usuario:   document.getElementById('usuario').value.trim(),
        password:  document.getElementById('password').value.trim()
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

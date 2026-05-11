<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
session_start();

require_once('class/Conexion.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $usuario  = trim($_POST['usuario']  ?? '');
    $password = trim($_POST['password'] ?? '');

    $con = new Conexion();
    $q   = $con->prepare("SELECT id, nombre, apellidos FROM maestros WHERE (usuario = :u1 OR email = :u2) AND password = :p LIMIT 1");
    $q->execute([':u1' => $usuario, ':u2' => $usuario, ':p' => $password]);
    $maestro = $q->fetch(PDO::FETCH_ASSOC);
    $con = null;

    if ($maestro) {
        $_SESSION['maestro_id']     = $maestro['id'];
        $_SESSION['maestro_nombre'] = $maestro['nombre'] . ' ' . $maestro['apellidos'];
        header('Location: maestro.php');
        exit;
    } else {
        $error = 'Usuario o contraseña incorrectos';
    }
}

if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit;
}

if (!isset($_SESSION['maestro_id'])):
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SIAA - Acceso Maestro</title>
  <link rel="stylesheet" href="assets/plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="assets/css/adminlte.css">

<script>
history.pushState(null, null, location.href);
window.onpopstate = function () {
    history.pushState(null, null, location.href);
};
</script>
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="login-logo"><b>SIAA</b> - Maestro</div>
  <div class="card">
    <div class="card-body login-card-body">
      <p class="login-box-msg">Ingresa tus credenciales</p>
      <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
      <?php endif; ?>
      <form method="POST">
        <div class="input-group mb-3">
          <input type="text" name="usuario" class="form-control" placeholder="Usuario o Email" required autofocus>
          <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-user"></span></div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="password" name="password" class="form-control" placeholder="Contrasena" required>
          <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-lock"></span></div>
          </div>
        </div>
        <button type="submit" name="login" class="btn btn-primary btn-block">Iniciar sesion</button>
      </form>
    </div>
  </div>
</div>
<script src="assets/plugins/jquery/jquery.min.js"></script>
<script src="assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/adminlte.min.js"></script>
</body>
</html>
<?php
    exit;
endif;

$maestro_id = $_SESSION['maestro_id'];
$con = new Conexion();
$q   = $con->prepare("
    SELECT DISTINCT g.id, g.nombre, g.semestre
    FROM grupos g
    JOIN maestro_materia_grupo mmg ON mmg.grupo_id = g.id
    WHERE mmg.maestro_id = :mid
    ORDER BY g.semestre, g.nombre
");
$q->bindParam(':mid', $maestro_id);
$q->execute();
$grupos = $q->fetchAll(PDO::FETCH_ASSOC);
$con = null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SIAA - Panel Maestro</title>
  <link rel="stylesheet" href="assets/plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="assets/css/adminlte.css">
  <link rel="stylesheet" href="assets/plugins/sweetAlert2/sweetalert2.min.css">
  <style>
    .tab-content { display: none; }
    .tab-content.active { display: block; }
    .badge-presente    { background:#28a745; color:#fff; padding:3px 10px; border-radius:10px; }
    .badge-ausente     { background:#dc3545; color:#fff; padding:3px 10px; border-radius:10px; }
    .badge-justificado { background:#ffc107; color:#000; padding:3px 10px; border-radius:10px; }
  </style>
<script src="assets/plugins/sweetAlert2/sweetalert2.all.min.js"></script>
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
      </li>
    </ul>
    <ul class="navbar-nav ml-auto">
      <li class="nav-item">
        <span class="nav-link"><i class="fas fa-chalkboard-teacher"></i> <?php echo htmlspecialchars($_SESSION['maestro_nombre']); ?></span>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt"></i> Cerrar sesion</a>
      </li>
    </ul>
  </nav>

  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="#" class="brand-link">
      <span class="brand-text font-weight-light">SIAA - Maestro</span>
    </a>
    <div class="sidebar">
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column">
          <li class="nav-item">
            <a href="#" class="nav-link tab-link active" data-tab="pase">
              <i class="nav-icon fas fa-clipboard-check"></i>
              <p>Pase de Lista</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link tab-link" data-tab="historial">
              <i class="nav-icon fas fa-history"></i>
              <p>Historial</p>
            </a>
          </li>
        </ul>
      </nav>
    </div>
  </aside>

  <div class="content-wrapper" style="padding:20px">

    <div id="tab-pase" class="tab-content active">
      <h3 class="text-center mb-4">Pase de Asistencia</h3>

      <!-- Alerta de sesion abierta -->
      <div id="alertaSesionAbierta" class="alert alert-warning" style="display:none" data-sesion-id="">
        <i class="fas fa-exclamation-triangle"></i>
        <strong>Tienes una sesion de pase abierta.</strong>
        <button class="btn btn-sm btn-warning ml-2" onclick="reanudarSesion()">Reanudar</button>
        <button class="btn btn-sm btn-danger ml-1" onclick="finalizarSesionAbierta()">Cerrar sesion anterior</button>
      </div>

      <div class="form-row align-items-center mb-3">
        <div class="col-auto"><label>Selecciona grupo:</label></div>
        <div class="col-md-5">
          <select id="grupoSelect" class="form-control" onchange="cargarMaterias()">
            <option value="">-- Selecciona un grupo --</option>
            <?php foreach ($grupos as $g): ?>
              <option value="<?php echo $g['id']; ?>">
                Semestre <?php echo $g['semestre']; ?> - <?php echo htmlspecialchars($g['nombre']); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="form-row align-items-center mb-3" id="rowMateria" style="display:none">
        <div class="col-auto"><label>Selecciona materia:</label></div>
        <div class="col-md-5">
          <select id="materiaSelect" class="form-control">
            <option value="">-- Selecciona materia --</option>
          </select>
        </div>
      </div>

      <div class="form-row align-items-center mb-3">
        <div class="col-auto"><label>Escanear numero de control:</label></div>
        <div class="col-auto">
          <input type="text" id="scanInput" class="form-control" placeholder="Escanea o escribe" disabled>
        </div>
      </div>

      <table class="table table-bordered">
        <thead class="thead-dark">
          <tr>
            <th>Numero de Control</th>
            <th>Alumno</th>
            <th>Estado</th>
            <th>Hora</th>
          </tr>
        </thead>
        <tbody id="bodyPase">
          <tr><td colspan="4" class="text-center text-muted">Selecciona un grupo e inicia el pase</td></tr>
        </tbody>
      </table>

      <div class="text-center mt-3">
        <button id="btnIniciar"   class="btn btn-primary" onclick="iniciarPase()">Iniciar Pase</button>
        <button id="btnFinalizar" class="btn btn-danger"  onclick="finalizarPase()" disabled>Finalizar</button>
      </div>
    </div>

    <div id="tab-historial" class="tab-content">
      <h3 class="text-center mb-4">Historial de Asistencias</h3>

      <div class="form-row align-items-center mb-3">
        <div class="col-auto"><label>Selecciona grupo:</label></div>
        <div class="col-md-6">
          <select id="grupoHistorial" class="form-control" onchange="cargarHistorial()">
            <option value="">-- Selecciona un grupo --</option>
            <?php foreach ($grupos as $g): ?>
              <option value="<?php echo $g['id']; ?>">
                Semestre <?php echo $g['semestre']; ?> - <?php echo htmlspecialchars($g['nombre']); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <table class="table table-bordered table-hover">
        <thead class="thead-dark">
          <tr>
            <th>ID Sesion</th>
            <th>Inicio</th>
            <th>Fin</th>
            <th>Estado</th>
            <th>Detalle</th>
          </tr>
        </thead>
        <tbody id="bodyHistorial">
          <tr><td colspan="5" class="text-center text-muted">Selecciona un grupo</td></tr>
        </tbody>
      </table>
    </div>

  </div>

  <footer class="main-footer text-center">
    <p>SIAA - Sistema de Asistencias</p>
  </footer>
</div>

<script src="assets/plugins/jquery/jquery.min.js"></script>
<script src="assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/adminlte.min.js"></script>
<script>
var sesionId  = null;
var intervalo = null;

document.querySelectorAll('.tab-link').forEach(function(link) {
    link.addEventListener('click', function(e) {
        e.preventDefault();
        document.querySelectorAll('.tab-link').forEach(l => l.classList.remove('active'));
        document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
        this.classList.add('active');
        document.getElementById('tab-' + this.dataset.tab).classList.add('active');
    });
});

function cargarMaterias() {
    var grupoId = document.getElementById('grupoSelect').value;
    if (!grupoId) { document.getElementById('rowMateria').style.display='none'; return; }

    fetch('ajax.php?accion=materias&grupo_id=' + grupoId)
    .then(r => r.json())
    .then(data => {
        var sel = document.getElementById('materiaSelect');
        sel.innerHTML = '<option value="">-- Selecciona materia --</option>';
        data.forEach(function(m) {
            sel.innerHTML += '<option value="' + m.id + '">' + m.nombre + '</option>';
        });
        if (data.length === 1) {
            sel.value = data[0].id; // auto-seleccionar si solo hay una
        }
        document.getElementById('rowMateria').style.display = data.length > 0 ? 'flex' : 'none';
    });
}

function iniciarPase() {
    var grupoId   = document.getElementById('grupoSelect').value;
    var materiaId = document.getElementById('materiaSelect').value;
    if (!grupoId)   { Swal.fire({type:'warning',title:'Selecciona un grupo primero',timer:2000,showConfirmButton:false}); return; }
    if (!materiaId) { Swal.fire({type:'warning',title:'Selecciona una materia',timer:2000,showConfirmButton:false}); return; }
    fetch('ajax.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'accion=iniciar&grupo_id=' + grupoId + '&materia_id=' + materiaId
    })
    .then(r => r.json())
    .then(data => {
        if (data.ok) {
            sesionId = data.sesion_id;
            document.getElementById('scanInput').disabled    = false;
            document.getElementById('scanInput').focus();
            document.getElementById('btnIniciar').disabled   = true;
            document.getElementById('btnFinalizar').disabled = false;
            document.getElementById('grupoSelect').disabled  = true;
            actualizarTabla();
            intervalo = setInterval(actualizarTabla, 5000);
        } else {
            Swal.fire({type:'error',title:'Error al iniciar el pase',text:data.error||'',timer:2500,showConfirmButton:false});
        }
    });
}

document.getElementById('scanInput').addEventListener('keydown', function(e) {
    if (e.key === 'Enter') {
        var codigo = this.value.trim();
        if (!codigo || !sesionId) return;
        fetch('ajax.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'accion=marcar&sesion_id=' + sesionId + '&numero_control=' + encodeURIComponent(codigo)
        })
        .then(r => r.json())
        .then(data => {
            if (!data.ok) { Swal.fire({type:'error',title:'Alumno no encontrado',text:'No. Control: '+codigo,timer:2500,showConfirmButton:false}); }
            this.value = '';
            actualizarTabla();
        });
    }
});

function actualizarTabla() {
    if (!sesionId) return;
    fetch('ajax.php?accion=estado&sesion_id=' + sesionId)
    .then(r => r.json())
    .then(data => {
        var body = document.getElementById('bodyPase');
        body.innerHTML = '';
        data.forEach(function(al) {
            var badge = '';
            if (al.estado.toLowerCase() === 'presente')
                badge = '<span class="badge-presente">Presente</span>';
            else if (al.estado.toLowerCase() === 'ausente')
                badge = '<span class="badge-ausente">Ausente</span>';
            else
                badge = '<span class="badge-justificado">Justificado</span>';
            body.innerHTML += '<tr><td>' + al.numero_control + '</td><td>' + al.nombre + '</td><td>' + badge + '</td><td>' + (al.hora_registro || '-') + '</td></tr>';
        });
    });
}

function finalizarPase() {
    if (!sesionId) return;
    Swal.fire({
        type:'question', title:'Finalizar pase',
        text:'¿Seguro que deseas finalizar el pase de asistencia?',
        showCancelButton:true, confirmButtonColor:'#d33',
        confirmButtonText:'Si, finalizar', cancelButtonText:'Cancelar'
    }).then(function(result){
        if(!result.isConfirmed) return;
        fetch('ajax.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'accion=finalizar&sesion_id=' + sesionId
        })
        .then(r => r.json())
        .then(data => {
            if (data.ok) {
                clearInterval(intervalo);
                sesionId = null;
                // Limpiar tabla
                document.getElementById('bodyPase').innerHTML = '<tr><td colspan="4" class="text-center text-muted">Selecciona un grupo e inicia el pase</td></tr>';
                // Limpiar selects
                document.getElementById('grupoSelect').value    = '';
                document.getElementById('grupoSelect').disabled = false;
                document.getElementById('materiaSelect').innerHTML = '<option value="">-- Selecciona materia --</option>';
                document.getElementById('rowMateria').style.display = 'none';
                // Resetear controles
                document.getElementById('scanInput').value    = '';
                document.getElementById('scanInput').disabled = true;
                document.getElementById('btnIniciar').disabled   = false;
                document.getElementById('btnFinalizar').disabled = true;
                document.getElementById('alertaSesionAbierta').style.display = 'none';
                Swal.fire({type:'success',title:'Pase finalizado',text:'La sesion ha sido cerrada correctamente',timer:2500,showConfirmButton:false});
            }
        });
    });
}

// Verificar si hay sesion abierta al cargar
window.addEventListener('load', function() {
    verificarSesionAbierta();
});

function verificarSesionAbierta() {
    fetch('ajax.php?accion=sesion_abierta')
    .then(r => r.json())
    .then(data => {
        if (data.sesion_id) {
            sesionId = parseInt(data.sesion_id);
            var alerta = document.getElementById('alertaSesionAbierta');
            alerta.style.display = 'block';
            alerta.dataset.sesionId = sesionId;
            if (data.grupo_id) {
                document.getElementById('grupoSelect').value = data.grupo_id;
                cargarMaterias();
            }
        }
    }).catch(function(){});
}

function reanudarSesion() {
    if (!sesionId) return;
    document.getElementById('alertaSesionAbierta').style.display = 'none';
    document.getElementById('scanInput').disabled    = false;
    document.getElementById('scanInput').focus();
    document.getElementById('btnIniciar').disabled   = true;
    document.getElementById('btnFinalizar').disabled = false;
    document.getElementById('grupoSelect').disabled  = true;
    actualizarTabla();
    intervalo = setInterval(actualizarTabla, 5000);
    Swal.fire({type:'info',title:'Sesion reanudada',text:'Continuando el pase anterior',timer:2000,showConfirmButton:false});
}

function finalizarSesionAbierta() {
    // Leer sesionId del data attribute como respaldo
    if (!sesionId) {
        var alerta = document.getElementById('alertaSesionAbierta');
        sesionId = parseInt(alerta.dataset.sesionId) || 0;
    }
    if (!sesionId) {
        Swal.fire({type:'error',title:'Error',text:'No se encontro la sesion abierta',timer:2000,showConfirmButton:false});
        return;
    }
    Swal.fire({
        type:'warning', title:'Cerrar sesion anterior',
        text:'¿Seguro que deseas finalizar la sesion abierta?',
        showCancelButton:true, confirmButtonColor:'#d33',
        confirmButtonText:'Si, cerrar', cancelButtonText:'Cancelar'
    }).then(function(result){
        if(!result.isConfirmed) return;
        fetch('ajax.php', {
            method:'POST',
            headers:{'Content-Type':'application/x-www-form-urlencoded'},
            body:'accion=finalizar&sesion_id='+sesionId
        }).then(r=>r.json()).then(function(data){
            if(data.ok){
                sesionId = null;
                document.getElementById('alertaSesionAbierta').style.display = 'none';
                Swal.fire({type:'success',title:'Sesion cerrada',timer:2000,showConfirmButton:false});
            }
        });
    });
}

function cargarHistorial() {
    var grupoId = document.getElementById('grupoHistorial').value;
    if (!grupoId) return;
    fetch('ajax.php?accion=historial&grupo_id=' + grupoId)
    .then(r => r.json())
    .then(data => {
        var body = document.getElementById('bodyHistorial');
        body.innerHTML = '';
        if (!data.length) {
            body.innerHTML = '<tr><td colspan="5" class="text-center">No hay sesiones para este grupo</td></tr>';
            return;
        }
        data.forEach(function(s) {
            var badge = s.estado === 'finalizada'
                ? '<span class="badge-presente">Finalizada</span>'
                : '<span class="badge-justificado">Abierta</span>';
            body.innerHTML += '<tr><td>' + s.id + '</td><td>' + (s.inicio || '-') + '</td><td>' + (s.fin || '-') + '</td><td>' + badge + '</td><td class="text-center"><a href="maestro_detalle.php?sesion=' + s.id + '" class="btn btn-info btn-sm"><i class="fas fa-eye"></i> Ver</a></td></tr>';
        });
    });
}
</script>
</body>
</html>

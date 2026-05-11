<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
session_start();
if ($_SESSION['idRol'] == null) {
    header('Location: ../../login.php');
}
include_once('../../assets/template/header.php');
require_once('../../class/Conexion.php');

// Cargar grupos para el select
$con = new Conexion();
$q   = $con->prepare("SELECT id, nombre, semestre FROM grupos ORDER BY semestre, nombre");
$q->execute();
$grupos = $q->fetchAll(PDO::FETCH_ASSOC);
$con = null;
?>

<div class="content" id="content">
  <div class="container-fluid">
    <div class="row"><div class="col">

      <h3 class="text-center">Codigos de Barras</h3>
      <p class="text-center text-muted">Genera codigos de barras individuales o por grupo completo</p>

      <!-- ── Individual ─────────────────────────────────────────────────────── -->
      <div class="card mb-4">
        <div class="card-header"><strong><i class="fas fa-barcode"></i> Codigo Individual</strong></div>
        <div class="card-body">
          <div class="form-row align-items-end">
            <div class="form-group col-md-4">
              <label>Numero de Control</label>
              <input type="text" id="ncIndividual" class="form-control" placeholder="Ej. 22EN001">
            </div>
            <div class="form-group col-md-3">
              <a id="btnIndividual" href="#" onclick="generarIndividual()" class="btn btn-primary">
                <i class="fas fa-download"></i> Generar PNG
              </a>
            </div>
          </div>
          <div id="previewIndividual" class="mt-3" style="display:none">
            <img id="imgPreview" src="" alt="Codigo de barras" style="max-width:400px; border:1px solid #ddd; padding:10px">
            <br><br>
            <a id="linkDescargar" href="#" download class="btn btn-success">
              <i class="fas fa-download"></i> Descargar PNG
            </a>
          </div>
        </div>
      </div>

      <!-- ── Por Grupo (PDF) ────────────────────────────────────────────────── -->
      <div class="card mb-4">
        <div class="card-header"><strong><i class="fas fa-file-pdf"></i> Todos los Codigos por Grupo (PDF)</strong></div>
        <div class="card-body">
          <div class="form-row align-items-end">
            <div class="form-group col-md-5">
              <label>Selecciona Grupo</label>
              <select id="grupoSelect" class="form-control">
                <option value="">-- Todos los grupos --</option>
                <?php foreach ($grupos as $g): ?>
                  <option value="<?php echo $g['id']; ?>">
                    Semestre <?php echo $g['semestre']; ?> - <?php echo htmlspecialchars($g['nombre']); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group col-md-3">
              <a id="btnPDF" href="#" onclick="generarPDF()" class="btn btn-danger">
                <i class="fas fa-file-pdf"></i> Generar PDF
              </a>
            </div>
          </div>
        </div>
      </div>

    </div></div>
  </div>
</div>
</div>

<script>
function generarIndividual() {
    var nc = document.getElementById('ncIndividual').value.trim();
    if (!nc) { swal({type:'warning',title:'Ingresa un numero de control',timer:2000,showConfirmButton:false}); return; }

    // Mostrar preview usando la API de generación
    fetch('generar_codigo.php?nc=' + encodeURIComponent(nc) + '&preview=1')
    .then(r => r.json())
    .then(data => {
        if (data.ok) {
            document.getElementById('imgPreview').src = data.img;
            document.getElementById('linkDescargar').href = 'generar_codigo.php?nc=' + encodeURIComponent(nc) + '&download=1';
            document.getElementById('previewIndividual').style.display = 'block';
        } else {
            swal({type:'error',title:data.error || 'No se encontro el alumno',timer:2500,showConfirmButton:false});
        }
    });
}

function generarPDF() {
    var grupo = document.getElementById('grupoSelect').value;
    var url = 'generar_codigo.php?pdf=1';
    if (grupo) url += '&grupo_id=' + grupo;
    window.location.href = url;
}
</script>


<script>
// Limpiar historial del navegador al llegar aqui
if (window.history && window.history.replaceState) {
    window.history.replaceState(null, document.title, location.pathname);
}
</script>
<?php include_once '../../assets/template/footer.php'; ?>

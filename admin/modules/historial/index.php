<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
session_start();
if ($_SESSION['idRol'] == null) {
    header('Location: ../../login.php');
}
include_once('../../assets/template/header.php');
require_once('../../class/Conexion.php');

$conexion = new Conexion();

// Todas las sesiones con maestro y grupo
$consulta = $conexion->prepare("
    SELECT
        s.id        AS sesion_id,
        g.semestre,
        g.nombre    AS grupo,
        m.nombre    AS maestro,
        s.inicio,
        s.fin,
        s.estado
    FROM sesiones_asistencia s
    JOIN grupos   g ON g.id = s.grupo_id
    JOIN maestros m ON m.id = s.maestro_id
    ORDER BY g.semestre ASC, g.nombre ASC, s.inicio DESC
");
$consulta->execute();
$sesiones = $consulta->fetchAll(PDO::FETCH_ASSOC);
$conexion = null;
?>

<!-- Main content -->
<div class="content" id="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col">
        <h3 class="text-center">Historial de Asistencias</h3>
        <p class="text-center text-muted">Haz doble clic en una sesión para ver el detalle de asistencias</p>

        <!-- ── Tabla de sesiones ───────────────────────────────────────────── -->
        <table class="table table-bordered table-hover" id="table-data">
          <thead class="thead-dark">
            <tr>
              <th>Semestre</th>
              <th>Grupo</th>
              <th>Maestro</th>
              <th>Fecha Inicio</th>
              <th>Fecha Fin</th>
              <th>Estado</th>
              <th>Detalle</th>
            </tr>
          </thead>
          <tbody>
            <?php if (count($sesiones) > 0): ?>
              <?php foreach ($sesiones as $s): ?>
                <tr>
                  <td><?php echo htmlspecialchars($s['semestre']); ?></td>
                  <td><?php echo htmlspecialchars($s['grupo']); ?></td>
                  <td><?php echo htmlspecialchars($s['maestro']); ?></td>
                  <td><?php echo htmlspecialchars($s['inicio'] ?? '—'); ?></td>
                  <td><?php echo htmlspecialchars($s['fin'] ?? '—'); ?></td>
                  <td>
                    <?php if ($s['estado'] === 'finalizada'): ?>
                      <span class="badge badge-success">Finalizada</span>
                    <?php else: ?>
                      <span class="badge badge-warning">Abierta</span>
                    <?php endif; ?>
                  </td>
                  <td class="text-center">
                    <a href="detalle.php?sesion=<?php echo $s['sesion_id']; ?>"
                       class="btn btn-info btn-sm">
                      <i class="fas fa-eye"></i> Ver
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="7" class="text-center">No hay sesiones registradas</td></tr>
            <?php endif; ?>
          </tbody>
        </table>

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

<?php
session_start();
if (!isset($_SESSION['id'])) {
    header('Location: ' . str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/') - 2) . 'login.php');
    exit;
}
$role       = $_SESSION['role'];
$username   = $_SESSION['username'];
$base       = str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/') - 2);
?>
<!DOCTYPE html>
<html lang="es-MX">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SIAA | <?= $pageTitle ?? 'Panel' ?></title>
  <link rel="stylesheet" href="<?= $base ?>assets/plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="<?= $base ?>assets/css/adminlte.min.css">
  <link rel="stylesheet" href="<?= $base ?>assets/css/style.css">
  <link rel="stylesheet" href="<?= $base ?>assets/plugins/sweetAlert2/sweetalert2.min.css">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
      </li>
    </ul>
    <ul class="navbar-nav ml-auto">
      <li class="nav-item dropdown">
        <a class="nav-link" href="#" data-toggle="dropdown">
          <i class="fas fa-user-circle"></i> <?= htmlspecialchars($username) ?> &nbsp;<i class="fas fa-chevron-down"></i>
        </a>
        <div class="dropdown-menu dropdown-menu-right">
          <a class="dropdown-item" href="<?= $base ?>logout.php"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</a>
        </div>
      </li>
    </ul>
  </nav>

  <!-- Sidebar -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="<?= $base ?>index.php" class="brand-link">
      <img src="<?= $base ?>assets/img/gears.png" class="brand-image img-circle elevation-3" style="opacity:.8">
      <span class="brand-text font-weight-light">SIAA</span>
    </a>
    <div class="sidebar">
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image"><i class="fas fa-user-circle fa-2x text-white"></i></div>
        <div class="info"><a href="#" class="d-block text-white"><?= htmlspecialchars($username) ?></a>
          <small class="text-muted"><?= ucfirst($role) ?></small>
        </div>
      </div>
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
          <li class="nav-item">
            <a href="<?= $base ?>index.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'index.php' && !str_contains($_SERVER['PHP_SELF'], 'modules') ? 'active' : '' ?>">
              <i class="nav-icon fas fa-tachometer-alt"></i><p>Dashboard</p>
            </a>
          </li>
          <?php if ($role === 'admin'): ?>
          <li class="nav-item has-treeview">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-cogs"></i><p>Administración<i class="right fas fa-angle-left"></i></p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="<?= $base ?>modules/grupos/index.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i><p>Grupos</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?= $base ?>modules/alumnos/index.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i><p>Alumnos</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?= $base ?>modules/maestros/index.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i><p>Maestros</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?= $base ?>modules/asignaciones/index.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i><p>Asignaciones</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?= $base ?>modules/asistencias/historial.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i><p>Historial</p>
                </a>
              </li>
            </ul>
          </li>
          <?php endif; ?>
          <?php if ($role === 'maestro'): ?>
          <li class="nav-item">
            <a href="<?= $base ?>modules/asistencias/pase.php" class="nav-link">
              <i class="nav-icon fas fa-clipboard-list"></i><p>Pase de Lista</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?= $base ?>modules/asistencias/mi_historial.php" class="nav-link">
              <i class="nav-icon fas fa-history"></i><p>Mi Historial</p>
            </a>
          </li>
          <?php endif; ?>
        </ul>
      </nav>
    </div>
  </aside>

  <!-- Content Wrapper -->
  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 text-dark"><?= $pageTitle ?? 'Panel' ?></h1>
          </div>
        </div>
      </div>
    </div>
    <div class="content">
      <div class="container-fluid">

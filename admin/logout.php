<?php
session_start();

// Destruir toda sesión sin importar el rol
session_unset();
session_destroy();

// Redirigir al login de NOVA
header('Location: login.php');
exit;
?>

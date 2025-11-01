<?php
include('../app/config.php');
session_start();
// limpiar y destruir la sesión
$_SESSION = [];
session_unset();
session_destroy();

// redirigir al login
header('Location: ' . APP_URL . '/login');
exit;
?>
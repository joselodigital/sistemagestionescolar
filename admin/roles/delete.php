<?php
// Bridge para eliminar rol
include('../../app/config.php');

if (!isset($_GET['id'])) {
  header('Location: ' . APP_URL . '/admin/roles');
  exit;
}

$id = (int)$_GET['id'];
header('Location: ' . APP_URL . "/app/controllers/roles/eliminar.php?id={$id}");
exit;
?>
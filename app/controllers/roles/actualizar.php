<?php
session_start();
include('../../config.php');

try {
  if (!isset($_POST['id_rol'])) {
    $_SESSION['mensaje'] = 'ID de rol inválido';
    $_SESSION['icono'] = 'error';
    header('Location: ' . APP_URL . '/admin/roles');
    exit;
  }

  $id_rol = (int)$_POST['id_rol'];
  $nomb_rol = trim($_POST['txtnomb_rol'] ?? '');

  if ($nomb_rol === '') {
    $_SESSION['mensaje'] = 'El nombre del rol es obligatorio';
    $_SESSION['icono'] = 'error';
    header('Location: ' . APP_URL . "/admin/roles/edit.php?id={$id_rol}");
    exit;
  }

  $fyh_actualizacion = date('Y-m-d H:i:s');
  $sql = "UPDATE rol SET nomb_rol = :nomb_rol, fyh_actualizacion = :fyh_actualizacion WHERE id_rol = :id_rol";
  $stmt = $pdo->prepare($sql);
  $stmt->bindParam(':nomb_rol', $nomb_rol);
  $stmt->bindParam(':fyh_actualizacion', $fyh_actualizacion);
  $stmt->bindParam(':id_rol', $id_rol, PDO::PARAM_INT);

  if ($stmt->execute()) {
    $_SESSION['mensaje'] = 'Rol actualizado correctamente';
    $_SESSION['icono'] = 'success';
  } else {
    $_SESSION['mensaje'] = 'Error al actualizar el rol';
    $_SESSION['icono'] = 'error';
  }

  header('Location: ' . APP_URL . '/admin/roles');
  exit;
} catch (PDOException $e) {
  $_SESSION['mensaje'] = 'Error de base de datos: ' . $e->getMessage();
  $_SESSION['icono'] = 'error';
  header('Location: ' . APP_URL . '/admin/roles');
  exit;
}
?>
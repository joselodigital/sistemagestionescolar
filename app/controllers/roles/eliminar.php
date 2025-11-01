<?php
session_start();
include('../../config.php');

try {
  if (!isset($_GET['id'])) {
    $_SESSION['mensaje'] = 'ID de rol inválido';
    $_SESSION['icono'] = 'error';
    header('Location: ' . APP_URL . '/admin/roles');
    exit;
  }

  $id_rol = (int)$_GET['id'];

  // Verificar existencia y activo
  $check = $pdo->prepare("SELECT id_rol, esta_rol FROM rol WHERE id_rol = :id");
  $check->bindParam(':id', $id_rol, PDO::PARAM_INT);
  $check->execute();
  $rol = $check->fetch(PDO::FETCH_ASSOC);

  if (!$rol) {
    $_SESSION['mensaje'] = 'El rol no existe';
    $_SESSION['icono'] = 'error';
    header('Location: ' . APP_URL . '/admin/roles');
    exit;
  }

  $fyh_actualizacion = date('Y-m-d H:i:s');
  $sql = "UPDATE rol SET esta_rol = '0', fyh_actualizacion = :fyh_actualizacion WHERE id_rol = :id_rol";
  $stmt = $pdo->prepare($sql);
  $stmt->bindParam(':fyh_actualizacion', $fyh_actualizacion);
  $stmt->bindParam(':id_rol', $id_rol, PDO::PARAM_INT);

  if ($stmt->execute()) {
    $_SESSION['mensaje'] = 'Rol eliminado correctamente';
    $_SESSION['icono'] = 'success';
  } else {
    $_SESSION['mensaje'] = 'Error al eliminar el rol';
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
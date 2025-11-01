<?php
include('../../config.php');

// Verificar que se recibió el ID del usuario
if (!isset($_POST['id_usuario'])) {
    $_SESSION['mensaje'] = "Faltan datos requeridos";
    $_SESSION['icono'] = "error";
    header('Location: ' . APP_URL . '/admin/usuarios/');
    exit;
}

// Obtener el ID del usuario
$id_usuario = $_POST['id_usuario'];

// Preparar la consulta SQL (borrado lógico)
$sql = "UPDATE usuario SET esta_usua = '0' WHERE id_usuario = :id_usuario";
$query = $pdo->prepare($sql);
$query->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);

// Ejecutar la consulta
if ($query->execute()) {
    $_SESSION['mensaje'] = "Usuario eliminado correctamente";
    $_SESSION['icono'] = "success";
} else {
    $_SESSION['mensaje'] = "Error al eliminar el usuario";
    $_SESSION['icono'] = "error";
}

// Redirigir al listado de usuarios
header('Location: ' . APP_URL . '/admin/usuarios/');
exit;
?>
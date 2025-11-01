<?php
include('../../config.php');

// Verificar que se recibieron los datos del formulario
if (!isset($_POST['id_usuario']) || !isset($_POST['nombre']) || !isset($_POST['email']) || !isset($_POST['rol'])) {
    $_SESSION['mensaje'] = "Faltan datos requeridos";
    $_SESSION['icono'] = "error";
    header('Location: ' . APP_URL . '/admin/usuarios/');
    exit;
}

// Obtener los datos del formulario
$id_usuario = $_POST['id_usuario'];
$nombre = $_POST['nombre'];
$email = $_POST['email'];
$rol = $_POST['rol'];
$password = $_POST['password'];

// Preparar la consulta SQL
if (!empty($password)) {
    // Si se proporcionó una nueva contraseña, actualizarla también
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    $sql = "UPDATE usuario SET nomb_usua = :nombre, emai_usua = :email, carg_usua = :rol, password = :password WHERE id_usuario = :id_usuario";
    $query = $pdo->prepare($sql);
    $query->bindParam(':password', $password_hash, PDO::PARAM_STR);
} else {
    // Si no se proporcionó una nueva contraseña, mantener la actual
    $sql = "UPDATE usuario SET nomb_usua = :nombre, emai_usua = :email, carg_usua = :rol WHERE id_usuario = :id_usuario";
    $query = $pdo->prepare($sql);
}

// Vincular los parámetros
$query->bindParam(':nombre', $nombre, PDO::PARAM_STR);
$query->bindParam(':email', $email, PDO::PARAM_STR);
$query->bindParam(':rol', $rol, PDO::PARAM_STR);
$query->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);

// Ejecutar la consulta
if ($query->execute()) {
    $_SESSION['mensaje'] = "Usuario actualizado correctamente";
    $_SESSION['icono'] = "success";
} else {
    $_SESSION['mensaje'] = "Error al actualizar el usuario";
    $_SESSION['icono'] = "error";
}

// Redirigir al listado de usuarios
header('Location: ' . APP_URL . '/admin/usuarios/');
exit;
?>
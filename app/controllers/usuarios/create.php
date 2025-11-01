<?php
include('../../config.php');

// Verificar que se recibieron los datos del formulario
if (!isset($_POST['nombre']) || !isset($_POST['email']) || !isset($_POST['rol']) || !isset($_POST['password'])) {
    $_SESSION['mensaje'] = "Faltan datos requeridos";
    $_SESSION['icono'] = "error";
    header('Location: ' . APP_URL . '/admin/usuarios/');
    exit;
}

// Obtener los datos del formulario
$nombre = $_POST['nombre'];
$email = $_POST['email'];
$rol = $_POST['rol'];
$password = $_POST['password'];
$password_hash = password_hash($password, PASSWORD_DEFAULT);
$estado = '1'; // Usuario activo por defecto

// Verificar si el email ya existe
$sql_check = "SELECT COUNT(*) FROM usuario WHERE emai_usua = :email";
$query_check = $pdo->prepare($sql_check);
$query_check->bindParam(':email', $email, PDO::PARAM_STR);
$query_check->execute();

if ($query_check->fetchColumn() > 0) {
    $_SESSION['mensaje'] = "El email ya está registrado";
    $_SESSION['icono'] = "error";
    header('Location: ' . APP_URL . '/admin/usuarios/create.php');
    exit;
}

// Preparar la consulta SQL para insertar el nuevo usuario
$sql = "INSERT INTO usuario (nomb_usua, emai_usua, password, carg_usua, esta_usua) 
        VALUES (:nombre, :email, :password, :rol, :estado)";
$query = $pdo->prepare($sql);

// Vincular los parámetros
$query->bindParam(':nombre', $nombre, PDO::PARAM_STR);
$query->bindParam(':email', $email, PDO::PARAM_STR);
$query->bindParam(':password', $password_hash, PDO::PARAM_STR);
$query->bindParam(':rol', $rol, PDO::PARAM_STR);
$query->bindParam(':estado', $estado, PDO::PARAM_STR);

// Ejecutar la consulta
if ($query->execute()) {
    $_SESSION['mensaje'] = "Usuario creado correctamente";
    $_SESSION['icono'] = "success";
} else {
    $_SESSION['mensaje'] = "Error al crear el usuario";
    $_SESSION['icono'] = "error";
}

// Redirigir al listado de usuarios
header('Location: ' . APP_URL . '/admin/usuarios/');
exit;
?>
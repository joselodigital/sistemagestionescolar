<?php
// Verificar que se recibió el ID del rol
if (!isset($_GET['id'])) {
    // Si no se recibió el ID, redirigir al listado de roles
    header('Location: ' . APP_URL . '/admin/roles/');
    exit;
}

$id_rol = $_GET['id'];

// Consulta para obtener los datos del rol
$sql_rol = "SELECT * FROM rol WHERE id_rol = :id_rol AND esta_rol = '1'";
$query_rol = $pdo->prepare($sql_rol);
$query_rol->bindParam(':id_rol', $id_rol, PDO::PARAM_INT);
$query_rol->execute();

// Verificar si se encontró el rol
$rol = $query_rol->fetch(PDO::FETCH_ASSOC);

if (!$rol) {
    // Si no se encontró el rol, mostrar mensaje y redirigir
    $_SESSION['mensaje'] = "El rol solicitado no existe o fue eliminado";
    $_SESSION['icono'] = "error";
    header('Location: ' . APP_URL . '/admin/roles/');
    exit;
}

// Los datos del rol están disponibles en la variable $rol
// Por ejemplo: $rol['nomb_rol'], $rol['fyh_creacion'], etc.
?>
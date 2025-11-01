<?php
// Verificar que se recibió el ID del usuario
if (!isset($_GET['id'])) {
    // Si no se recibió el ID, redirigir al listado de usuarios
    header('Location: ' . APP_URL . '/admin/usuarios/');
    exit;
}

$id_usuario = $_GET['id'];

// Consulta para obtener los datos del usuario
$sql_usuario = "SELECT u.*, r.nomb_rol FROM usuario u 
LEFT JOIN rol r ON r.nomb_rol COLLATE utf8mb4_spanish_ci = u.carg_usua 
WHERE u.id_usuario = :id_usuario AND u.esta_usua = '1'";
$query_usuario = $pdo->prepare($sql_usuario);
$query_usuario->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
$query_usuario->execute();

// Verificar si se encontró el usuario
$usuario = $query_usuario->fetch(PDO::FETCH_ASSOC);

if (!$usuario) {
    // Si no se encontró el usuario, mostrar mensaje y redirigir
    $_SESSION['mensaje'] = "El usuario solicitado no existe o fue eliminado";
    $_SESSION['icono'] = "error";
    header('Location: ' . APP_URL . '/admin/usuarios/');
    exit;
}

// Los datos del usuario están disponibles en la variable $usuario
// Por ejemplo: $usuario['nomb_usua'], $usuario['emai_usua'], etc.
?>
<?php
include('../../../app/config.php');
session_start(); // iniciar sesión una sola vez

$nomb_rol = isset($_POST['txtnomb_rol']) ? trim($_POST['txtnomb_rol']) : '';
$nomb_rol = mb_strtoupper($nomb_rol, 'UTF-8');

// validar que no se envíe vacío
if ($nomb_rol === '') {
    $_SESSION['mensaje'] = "Debe ingresar un rol";
    $_SESSION['icono']   = "error";
    header('Location: ' . APP_URL . '/admin/roles/');
    exit;
}

$sql = $pdo->prepare("
    INSERT INTO rol (nomb_rol, fyh_creacion, esta_rol) 
    VALUES (:nomb_rol, :fyh_creacion, :esta_rol)
");

$sql->bindParam(':nomb_rol',   $nomb_rol,           PDO::PARAM_STR);
$sql->bindParam(':fyh_creacion',$fechahora,         PDO::PARAM_STR);   // de config.php
$sql->bindParam(':esta_rol',   $estado_de_registro, PDO::PARAM_STR);   // de config.php

try {
    if ($sql->execute()) {
        $_SESSION['mensaje'] = "Registro agregado exitosamente";
        $_SESSION['icono']   = "success";
        // Redirigir a la página de listado de roles:
        header('Location: ' . APP_URL . '/admin/roles/');
        exit;
    } else {
        $_SESSION['mensaje'] = "No se pudo agregar registro";
        $_SESSION['icono']   = "error";
        header('Location: ' . APP_URL . '/admin/roles/');
        exit;
    }
} catch (Exception $e) {
    // Si tu tabla tiene UNIQUE en nomb_rol, este código captura duplicados (SQLSTATE 23000)
    if ($e->getCode() === '23000') {
        $_SESSION['mensaje'] = "Este rol ya existe en la base de datos";
    } else {
        $_SESSION['mensaje'] = "Error al guardar: " . $e->getMessage();
    }
    $_SESSION['icono'] = "error";
    header('Location: ' . APP_URL . '/admin/roles/');
    exit;
}

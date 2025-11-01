<?php
define('SERVIDOR', 'localhost');
define('USUARIO', 'root');
define('PASSWORD', '');
define('BD', 'gestionescolar16157');
define('APP_NAME', 'SISTEMA DE GESTION ESCOLAR');
define('APP_URL', 'http://localhost/sisgestionescolar16157');
//variables de conexión a la base de datos
$servidor = "mysql:dbname=" . BD . ";hot=" . SERVIDOR;

try {
    $pdo = new PDO($servidor, USUARIO, PASSWORD, array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    //echo "CONEXION ESTABLECIDA A LA BASE DE DATOS";
} catch (PDOException $e) {
    echo "ERROR DE CONEXION!!!";
    print_r($e);
}
//definir variables globales
date_default_timezone_set("America/Lima");
$fechahora = date('Y-m-d H:m:s');
$fecha_actual = date('Y-m-d');
$dia_actual = date('d');
$mes_actual = date('m');
$anio_actual = date('Y');

$estado_de_registro = '1';
//ejemplo de uso
//echo "El día de hoy ".$dia_actual." en el mes de ".$mes_actual." del año ".$anio_actual;
?>
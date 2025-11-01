<?php
//establecer la conexión a la bdd
include('../app/config.php');

$email=$_POST['email'];
$password=$_POST['password'];

$sql="SELECT * FROM usuario WHERE emai_usua='$email'";
$query=$pdo->prepare($sql);
$query->execute();

$usuarios=$query->fetchAll(PDO::FETCH_ASSOC);
//print_r($usuarios);
//validar password
$contador=0;

foreach($usuarios as $usuario){
    $password_tabla=$usuario['password'];
    $contador=$contador+1;
}

// soporta contraseñas hasheadas y en texto plano (compatibilidad)
if($contador>0 && (password_verify($password, $password_tabla) || $password==$password_tabla)){
    session_start();
    $_SESSION['mensaje']="Bienvenido al sistema";
    $_SESSION['icono']="success"; 
    $_SESSION['sesion_email']="$email";    
    header('Location:'.APP_URL."/admin");
}else{    
    session_start();
    $_SESSION['mensaje']="El email o clave son incorrectos, vuelva a intentarlo";    
    header('Location:'.APP_URL."/login");
}

?>